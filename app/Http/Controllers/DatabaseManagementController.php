<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class DatabaseManagementController extends Controller
{
    public function index()
    {
        // Get all tables and filter out system tables
        $allTables = Schema::getTableListing();
        $excludePatterns = ['phpmyadmin', 'information_schema', 'performance_schema', 'mysql', 'sys'];

        $tables = array_filter($allTables, function ($table) use ($excludePatterns) {
            foreach ($excludePatterns as $pattern) {
                if (stripos($table, $pattern) !== false) {
                    return false;
                }
            }
            return true;
        });

        // Remove database prefix from table names if present
        $tables = array_map(function ($table) {
            // If table name contains a dot, take only the part after the last dot
            if (strpos($table, '.') !== false) {
                $parts = explode('.', $table);
                return end($parts);
            }
            return $table;
        }, $tables);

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

    public function backup(Request $request)
    {
        $request->validate([
            'format' => 'required|in:sql,csv',
            'tables' => 'required|array',
            'filename' => 'nullable|string|max:100|regex:/^[a-zA-Z0-9_-]+$/',
        ]);

        $tables = $request->input('tables');
        $format = $request->input('format');

        // Use custom filename or generate default
        $customFilename = $request->input('filename');
        if ($customFilename) {
            $filename = $customFilename . '_' . date('Y-m-d_H-i-s');
        } else {
            $filename = 'backup_' . date('Y-m-d_H-i-s');
        }

        if ($format === 'sql') {
            return $this->backupSql($tables, $filename);
        } else {
            return $this->backupCsv($tables, $filename);
        }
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
                $values = array_map(function ($value) {
                    if (is_null($value))
                        return "NULL";
                    return "'" . addslashes($value) . "'";
                }, $row);
                $content .= "INSERT INTO `$table` VALUES (" . implode(", ", $values) . ");\n";
            }
            $content .= "\n";
        }

        $content .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $path = 'backups/' . $filename . '.sql';
        Storage::put($path, $content);

        return back()->with('success', 'Backup SQL creado exitosamente.');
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

    public function backupEnv()
    {
        if (!file_exists(base_path('.env'))) {
            return back()->with('error', 'El archivo .env no existe.');
        }

        $filename = '.env.backup_' . date('Y-m-d_H-i-s');
        $path = 'env_backups/' . $filename;

        // Ensure directory exists
        if (!Storage::exists('env_backups')) {
            Storage::makeDirectory('env_backups');
        }

        Storage::put($path, file_get_contents(base_path('.env')));

        return back()->with('success', 'Backup del archivo .env creado exitosamente en: ' . $path);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required',
        ]);

        $path = 'backups/' . $request->input('backup_file');
        if (!Storage::exists($path)) {
            return back()->with('error', 'El archivo de backup no existe.');
        }

        $extension = pathinfo($request->input('backup_file'), PATHINFO_EXTENSION);

        if ($extension === 'sql') {
            $content = Storage::get($path);
            DB::unprepared($content);
            return back()->with('success', 'Base de datos restaurada exitosamente desde SQL.');
        } else {
            // Check if it's a CSV backup folder
            if (Storage::directoryExists($path)) {
                // Restore from CSV folder
                $csvFiles = Storage::files($path);

                DB::statement('SET FOREIGN_KEY_CHECKS=0;');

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

                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
                return back()->with('success', 'Base de datos restaurada exitosamente desde CSV. Se restauraron ' . $tablesRestored . ' tablas.');
            }
        }

        return back()->with('error', 'Formato de archivo no soportado.');
    }

    public function reset()
    {
        $allTables = Schema::getTableListing();
        $excludeTables = ['migrations', 'sessions', 'cache', 'cache_locks', 'jobs', 'failed_jobs'];
        $excludePatterns = ['phpmyadmin', 'information_schema', 'performance_schema', 'mysql', 'sys', 'pma__'];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($allTables as $table) {
            // Remove database prefix from table name if present
            $cleanTableName = $table;
            if (strpos($table, '.') !== false) {
                $parts = explode('.', $table);
                $cleanTableName = end($parts);
            }

            // Skip excluded tables
            if (in_array($cleanTableName, $excludeTables))
                continue;

            // Skip system tables by pattern
            $skipTable = false;
            foreach ($excludePatterns as $pattern) {
                if (stripos($cleanTableName, $pattern) !== false) {
                    $skipTable = true;
                    break;
                }
            }
            if ($skipTable)
                continue;

            if ($cleanTableName === 'users') {
                // Delete all except users with ID 1 and 2
                DB::table('users')
                    ->whereNotIn('id', [1, 2])
                    ->delete();
            } else {
                // Use the clean table name for the operation
                DB::table($cleanTableName)->truncate();
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return back()->with('success', 'Base de datos reseteada exitosamente (Usuarios con ID 1 y 2 preservados).');
    }
}
