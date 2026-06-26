<?php

namespace App\Http\Controllers;

use App\Http\Requests\DatabaseBackupRequest;
use App\Http\Requests\DatabaseRestoreRequest;
use App\Jobs\ProcessDatabaseBackup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class DatabaseManagementController extends Controller
{
    public function index()
    {
        // Get all tables and filter only those from current database
        $allTables = Schema::getTableListing();
        $currentDb = config('database.connections.' . config('database.default') . '.database');

        $tables = [];
        foreach ($allTables as $table) {
            if (strpos($table, '.') !== false) {
                [$db, $name] = explode('.', $table, 2);
                if ($db === $currentDb) {
                    $tables[] = $name;
                }
            } else {
                $tables[] = $table;
            }
        }

        sort($tables);

        // Get existing backups (both files and directories)
        $backups = [];

        // Get SQL backup files
        $files = Storage::files('backups');
        foreach ($files as $file) {
            $backups[] = [
                'name' => basename($file),
                'size' => Storage::size($file),
                'date' => Storage::lastModified($file),
                'path' => $file,
                'type' => 'file'
            ];
        }

        // Get CSV backup folders
        $directories = Storage::directories('backups');
        foreach ($directories as $dir) {
            // Calculate total size of folder
            $totalSize = 0;
            $dirFiles = Storage::allFiles($dir);
            foreach ($dirFiles as $file) {
                $totalSize += Storage::size($file);
            }

            $backups[] = [
                'name' => basename($dir),
                'size' => $totalSize,
                'date' => Storage::lastModified($dir),
                'path' => $dir,
                'type' => 'folder'
            ];
        }

        // Sort backups by date desc
        usort($backups, function ($a, $b) {
            return $b['date'] - $a['date'];
        });

        return view('admin.database.index', compact('tables', 'backups'));
    }

    public function backup(DatabaseBackupRequest $request)
    {
        $request->validated();

        $tables = $this->filterValidTables($request->input('tables'));
        $format = $request->input('format');

        $customFilename = $request->input('filename');
        $filename = $customFilename
            ? $customFilename . '_' . date('Y-m-d_H-i-s')
            : 'backup_' . date('Y-m-d_H-i-s');

        ProcessDatabaseBackup::dispatch(
            format: $format,
            tables: $tables,
            filename: $filename,
            userId: auth()->id(),
        );

        $label = $format === 'sql' ? 'SQL' : 'CSV';
        return back()->with('success', "Backup {$label} en proceso. El archivo estará disponible en breve.");
    }

    private function backupSql($tables, $filename)
    {
        $content = "-- Database Backup \n";
        $content .= "-- Date: " . date('Y-m-d H:i:s') . "\n\n";
        $content .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            // Structure
            $createTable = DB::select("SHOW CREATE TABLE `$table`");
            $createTableArray = (array) $createTable[0];
            $createTableSql = $createTableArray['Create Table'];
            $content .= "DROP TABLE IF EXISTS `$table`;\n";
            $content .= $createTableSql . ";\n\n";

            // Data
            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $row = (array) $row;
                $pdo = DB::getPdo();
                $values = array_map(function ($value) use ($pdo) {
                    if (is_null($value))
                        return "NULL";
                    return $pdo->quote($value);
                }, $row);
                $content .= "INSERT INTO `$table` VALUES (" . implode(", ", $values) . ");\n";
            }
            $content .= "\n";
        }

        $content .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $path = 'backups/' . $filename . '.sql';
        Storage::put($path, $content);

        return back()->with('success', 'notifications.backup_sql_created');
    }

    private function backupCsv($tables, $filename)
    {
        // Create a subfolder for this backup
        $backupFolder = 'backups/' . $filename;

        if (!Storage::exists($backupFolder)) {
            Storage::makeDirectory($backupFolder);
        }

        $filesCreated = 0;

        foreach ($tables as $table) {
            $rows = DB::table($table)->get();
            if ($rows->count() > 0) {
                $csvContent = fopen('php://temp', 'r+');

                // Headers
                fputcsv($csvContent, array_keys((array) $rows[0]));

                // Rows
                foreach ($rows as $row) {
                    fputcsv($csvContent, (array) $row);
                }

                rewind($csvContent);
                $csvData = stream_get_contents($csvContent);
                fclose($csvContent);

                // Save CSV file
                Storage::put($backupFolder . '/' . $table . '.csv', $csvData);
                $filesCreated++;
            }
        }

        // Create a README file with backup info
        $readmeContent = "Backup CSV\n";
        $readmeContent .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
        $readmeContent .= "Tablas exportadas: " . $filesCreated . "\n\n";
        $readmeContent .= "Archivos incluidos:\n";

        $files = Storage::files($backupFolder);
        foreach ($files as $file) {
            $readmeContent .= "- " . basename($file) . "\n";
        }

        Storage::put($backupFolder . '/README.txt', $readmeContent);

        return back()->with('success', 'Backup CSV creado exitosamente. Se crearon ' . $filesCreated . ' archivos en la carpeta: ' . $filename);
    }

    public function restore(DatabaseRestoreRequest $request)
    {
        $request->validated();

        $path = 'backups/' . $request->input('backup_file');
        if (!Storage::exists($path)) {
            return back()->with('error', 'notifications.backup_not_found');
        }

        $extension = pathinfo($request->input('backup_file'), PATHINFO_EXTENSION);

        if ($extension === 'sql') {
            $content = Storage::get($path);
            DB::unprepared($content);
            return back()->with('success', 'notifications.db_restored_sql');
        } else {
            // Check if it's a CSV backup folder
            if (Storage::directoryExists($path)) {
                // Restore from CSV folder
                $csvFiles = Storage::files($path);

                $this->disableForeignKeys();

                $tablesRestored = 0;
                foreach ($csvFiles as $file) {
                    $filename = basename($file);

                    // Skip README file
                    if ($filename === 'README.txt') {
                        continue;
                    }

                    $tableName = pathinfo($filename, PATHINFO_FILENAME);

                    if (Schema::hasTable($tableName)) {
                        $content = Storage::get($file);
                        $lines = explode("\n", trim($content));
                        $headers = str_getcsv(array_shift($lines));

                        DB::table($tableName)->truncate();

                        foreach ($lines as $line) {
                            if (empty($line))
                                continue;
                            $data = str_getcsv($line);
                            if (count($headers) == count($data)) {
                                $row = array_combine($headers, $data);

                                // Convert empty strings to NULL
                                $row = array_map(function ($value) {
                                    return ($value === '' || $value === null) ? null : $value;
                                }, $row);

                                DB::table($tableName)->insert($row);
                            }
                        }
                        $tablesRestored++;
                    }
                }

                $this->enableForeignKeys();
                return back()->with('success', 'Base de datos restaurada exitosamente desde CSV. Se restauraron ' . $tablesRestored . ' tablas.');
            }
        }

        return back()->with('error', 'notifications.format_not_supported');
    }

    private function filterValidTables(array $tables): array
    {
        $allTables = Schema::getTableListing();
        $currentDb = config('database.connections.' . config('database.default') . '.database');

        $normalized = [];
        foreach ($allTables as $table) {
            if (strpos($table, '.') !== false) {
                [$db, $name] = explode('.', $table, 2);
                if ($db === $currentDb) {
                    $normalized[] = $name;
                }
            } else {
                $normalized[] = $table;
            }
        }

        return array_values(array_intersect($tables, $normalized));
    }

    public function reset()
    {
        $allTables = Schema::getTableListing();
        $currentDb = config('database.connections.' . config('database.default') . '.database');
        $excludeTables = ['migrations', 'sessions', 'cache', 'cache_locks', 'jobs', 'failed_jobs'];

        $this->disableForeignKeys();

        foreach ($allTables as $table) {
            // Only process tables from current database
            $cleanTableName = $table;
            if (strpos($table, '.') !== false) {
                [$db, $name] = explode('.', $table, 2);
                if ($db !== $currentDb) {
                    continue;
                }
                $cleanTableName = $name;
            }

            // Skip excluded tables
            if (in_array($cleanTableName, $excludeTables))
                continue;

            if ($cleanTableName === 'users') {
                // Delete all except admin and test users
                DB::table('users')
                    ->whereNotIn('id', [1, 2])
                    ->delete();
            } else {
                DB::table($cleanTableName)->truncate();
            }
        }

        $this->enableForeignKeys();

        return back()->with('success', 'notifications.db_reset');
    }

    private function disableForeignKeys(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }
    }

    private function enableForeignKeys(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
