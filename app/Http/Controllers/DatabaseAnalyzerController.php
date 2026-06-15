<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseAnalyzerController extends Controller
{
    public function index()
    {
        $connection = config('database.default');
        $config = config("database.connections.$connection");

        $dbInfo = [
            'driver' => $connection,
            'host' => $config['host'] ?? 'N/A',
            'port' => $config['port'] ?? 'N/A',
            'database' => $config['database'] ?? 'N/A',
            'username' => $config['username'] ?? 'N/A',
            'is_remote' => !in_array($config['host'] ?? '', ['127.0.0.1', 'localhost', ''],
                true),
            'version' => '',
        ];

        try {
            $dbInfo['version'] = DB::selectOne('SELECT VERSION() AS version')?->version ?? 'N/A';
        } catch (\Exception) {
            $dbInfo['version'] = 'No disponible';
        }

        return view('admin.database.analyzer', compact('dbInfo'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'path' => 'nullable|string',
        ]);

        $customPath = $request->input('path');
        $files = [];

        // Scannear backups del sistema
        if (Storage::exists('backups')) {
            $backupFiles = Storage::allFiles('backups');
            foreach ($backupFiles as $file) {
                $ext = pathinfo($file, PATHINFO_EXTENSION);
                if (in_array($ext, ['sql', 'csv'], true)) {
                    $files[] = [
                        'name' => basename($file),
                        'path' => $file,
                        'size' => Storage::size($file),
                        'date' => date('d/m/Y H:i', Storage::lastModified($file)),
                        'source' => 'storage',
                    ];
                }
            }
        }

        // Scannear ruta personalizada si se proporcionó
        if ($customPath && File::isDirectory($customPath)) {
            $customFiles = File::allFiles($customPath);
            foreach ($customFiles as $file) {
                $ext = $file->getExtension();
                if (in_array($ext, ['sql', 'csv'], true)) {
                    $files[] = [
                        'name' => $file->getFilename(),
                        'path' => $file->getRealPath(),
                        'size' => $file->getSize(),
                        'date' => date('d/m/Y H:i', $file->getMTime()),
                        'source' => 'custom',
                    ];
                }
            }
        }

        // Ordenar por fecha descendente
        usort($files, function ($a, $b) {
            return $b['date'] <=> $a['date'];
        });

        $connection = config('database.default');
        $config = config("database.connections.$connection");
        $dbInfo = [
            'driver' => $connection,
            'host' => $config['host'] ?? 'N/A',
            'port' => $config['port'] ?? 'N/A',
            'database' => $config['database'] ?? 'N/A',
            'username' => $config['username'] ?? 'N/A',
            'is_remote' => !in_array($config['host'] ?? '', ['127.0.0.1', 'localhost', ''],
                true),
            'version' => '',
        ];

        try {
            $dbInfo['version'] = DB::selectOne('SELECT VERSION() AS version')?->version ?? 'N/A';
        } catch (\Exception) {
            $dbInfo['version'] = 'No disponible';
        }

        $selectedPath = $customPath;

        return view('admin.database.analyzer', compact('files', 'dbInfo', 'selectedPath'));
    }

    public function browse(Request $request)
    {
        $request->validate([
            'path' => 'nullable|string',
        ]);

        $currentPath = $request->input('path', '');
        if ($currentPath === '' || $currentPath === null) {
            // Mostrar unidades en Windows o raíz en Linux
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $drives = range('A', 'Z');
                $entries = [];
                foreach ($drives as $d) {
                    $drivePath = $d . ':\\';
                    if (is_dir($drivePath)) {
                        $entries[] = [
                            'name' => $drivePath,
                            'type' => 'dir',
                            'path' => $drivePath,
                        ];
                    }
                }
                return response()->json(['entries' => $entries, 'current' => '']);
            } else {
                $currentPath = '/';
            }
        }

        $currentPath = rtrim($currentPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        if (!is_dir($currentPath)) {
            return response()->json(['error' => 'La ruta no existe o no es un directorio.'], 400);
        }

        $entries = [];

        // Directorio padre
        $parentDir = dirname(rtrim($currentPath, DIRECTORY_SEPARATOR));
        if ($parentDir !== $currentPath && $parentDir !== '.' && $parentDir !== '') {
            $entries[] = [
                'name' => '..',
                'type' => 'dir',
                'path' => $parentDir,
            ];
        }

        try {
            $items = scandir($currentPath);
            foreach ($items as $item) {
                if ($item === '.' || $item === '..') continue;

                $fullPath = $currentPath . $item;
                if (is_dir($fullPath)) {
                    $entries[] = [
                        'name' => $item . DIRECTORY_SEPARATOR,
                        'type' => 'dir',
                        'path' => $fullPath,
                    ];
                } elseif (in_array(strtolower(pathinfo($item, PATHINFO_EXTENSION)), ['sql', 'csv'])) {
                    $entries[] = [
                        'name' => $item,
                        'type' => 'file',
                        'path' => $fullPath,
                        'size' => filesize($fullPath),
                    ];
                }
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al leer el directorio: ' . $e->getMessage()], 500);
        }

        return response()->json(['entries' => $entries, 'current' => $currentPath]);
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string',
            'source' => 'required|in:storage,custom',
        ]);

        $filePath = $request->input('file_path');
        $source = $request->input('source');
        $content = '';
        $fileName = basename($filePath);
        $fileSize = 0;

        if ($source === 'storage') {
            if (!Storage::exists($filePath)) {
                return back()->with('error', 'El archivo no existe en el almacenamiento.');
            }
            $content = Storage::get($filePath);
            $fileSize = Storage::size($filePath);
        } else {
            if (!File::exists($filePath)) {
                return back()->with('error', 'El archivo no existe en la ruta especificada.');
            }
            $content = File::get($filePath);
            $fileSize = File::size($filePath);
        }

        $ext = pathinfo($filePath, PATHINFO_EXTENSION);
        $analysis = [];

        if ($ext === 'sql') {
            $analysis = $this->analyzeSql($content);
        } elseif ($ext === 'csv') {
            $analysis = $this->analyzeCsv($content, $fileName);
        }

        $analysis['file_name'] = $fileName;
        $analysis['file_size'] = $this->formatBytes($fileSize);
        $analysis['extension'] = $ext;

        $connection = config('database.default');
        $config = config("database.connections.$connection");
        $dbInfo = [
            'driver' => $connection,
            'host' => $config['host'] ?? 'N/A',
            'port' => $config['port'] ?? 'N/A',
            'database' => $config['database'] ?? 'N/A',
            'username' => $config['username'] ?? 'N/A',
            'is_remote' => !in_array($config['host'] ?? '', ['127.0.0.1', 'localhost', ''],
                true),
            'version' => '',
        ];

        try {
            $dbInfo['version'] = DB::selectOne('SELECT VERSION() AS version')?->version ?? 'N/A';
        } catch (\Exception) {
            $dbInfo['version'] = 'No disponible';
        }

        return view('admin.database.analyzer', compact('analysis', 'dbInfo'));
    }

    private function analyzeSql(string $content): array
    {
        $tables = [];
        $totalInserts = 0;
        $lines = explode("\n", $content);

        $currentTable = '';
        $tableColumns = [];
        $createStatements = [];
        $insertCounts = [];
        $insertSamples = [];
        $insertColumns = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);

            // Detectar CREATE TABLE
            if (preg_match('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(?:`?(\w+)`?)/i', $trimmed, $m)) {
                $currentTable = $m[1];
                $createStatements[$currentTable] = $trimmed;
                $insertCounts[$currentTable] = 0;
                $insertSamples[$currentTable] = [];
            }

            // Detectar columnas dentro del CREATE TABLE
            if ($currentTable && preg_match('/^\s*`?(\w+)`?\s+/', $trimmed, $m)) {
                if (!in_array($m[1], ['PRIMARY', 'KEY', 'INDEX', 'UNIQUE', 'CONSTRAINT', 'FOREIGN'], true)) {
                    $tableColumns[$currentTable][] = $m[1];
                }
            }

            if (preg_match('/^\s*\)\s*;/', $trimmed)) {
                $currentTable = '';
            }

            // Extraer INSERT INTO con datos
            if (preg_match('/INSERT\s+INTO\s+(?:`?(\w+)`?)\s*(?:\(([^)]*)\))?\s*VALUES\s*(.*)/is', $trimmed, $m)) {
                $table = $m[1];
                if (!isset($insertCounts[$table])) {
                    $insertCounts[$table] = 0;
                    $insertSamples[$table] = [];
                }
                $insertCounts[$table]++;
                $totalInserts++;

                // Extraer columnas del INSERT si están explícitas
                if (!empty($m[2]) && !isset($insertColumns[$table])) {
                    $insertColumns[$table] = array_map('trim', explode(',', $m[2]));
                    $insertColumns[$table] = array_map(function ($c) {
                        return trim($c, '`"\' ');
                    }, $insertColumns[$table]);
                }

                // Capturar hasta 5 filas de muestra
                if (count($insertSamples[$table]) < 5) {
                    $valuesPart = $m[3];
                    preg_match_all('/\((?>[^()]|(?R))*\)/', $valuesPart, $valMatches);
                    foreach ($valMatches[0] as $vm) {
                        if (count($insertSamples[$table]) >= 5) break;
                        $insertSamples[$table][] = $this->parseSqlValues($vm);
                    }
                }
            }
        }

        foreach ($insertCounts as $table => $count) {
            $columns = $tableColumns[$table] ?? $insertColumns[$table] ?? [];
            $tables[] = [
                'name' => $table,
                'columns' => $columns,
                'row_count' => $count,
                'create_sql' => $createStatements[$table] ?? '',
                'sample_data' => $insertSamples[$table] ?? [],
            ];
        }

        // Si no se detectaron CREATE TABLE, intentar solo INSERTs
        if (empty($tables) && $totalInserts > 0) {
            foreach ($insertCounts as $table => $count) {
                $columns = $insertColumns[$table] ?? [];
                $tables[] = [
                    'name' => $table,
                    'columns' => $columns,
                    'row_count' => $count,
                    'create_sql' => '',
                    'sample_data' => $insertSamples[$table] ?? [],
                ];
            }
        }

        return [
            'tables' => $tables,
            'total_tables' => count($tables),
            'total_rows' => $totalInserts,
            'total_lines' => count($lines),
            'has_structure' => !empty($createStatements),
        ];
    }

    private function parseSqlValues(string $values): array
    {
        $values = trim($values, '()');
        $result = [];
        $current = '';
        $inString = false;
        $quoteChar = '';
        $len = strlen($values);

        for ($i = 0; $i < $len; $i++) {
            $ch = $values[$i];

            if ($inString) {
                if ($ch === '\\' && $i + 1 < $len) {
                    $current .= $ch . $values[$i + 1];
                    $i++;
                } elseif ($ch === $quoteChar) {
                    $inString = false;
                }
                $current .= $ch;
            } else {
                if ($ch === "'" || $ch === '"') {
                    $inString = true;
                    $quoteChar = $ch;
                    $current .= $ch;
                } elseif ($ch === ',') {
                    $result[] = trim($current);
                    $current = '';
                } else {
                    $current .= $ch;
                }
            }
        }
        if ($current !== '') {
            $result[] = trim($current);
        }

        return $result;
    }

    private function analyzeCsv(string $content, string $fileName): array
    {
        $lines = explode("\n", trim($content));
        $headers = [];
        $sampleData = [];
        $rowCount = 0;

        if (count($lines) > 0) {
            $headers = str_getcsv(array_shift($lines));
            $rowCount = count($lines);

            // Tomar hasta 5 filas de muestra
            for ($i = 0; $i < min(5, count($lines)); $i++) {
                if (!empty(trim($lines[$i]))) {
                    $sampleData[] = str_getcsv($lines[$i]);
                }
            }

            // Filtrar líneas vacías del conteo
            $rowCount = count(array_filter($lines, fn($l) => !empty(trim($l))));
        }

        $tableName = pathinfo($fileName, PATHINFO_FILENAME);

        return [
            'tables' => [
                [
                    'name' => $tableName,
                    'columns' => $headers,
                    'row_count' => $rowCount,
                    'create_sql' => '',
                    'sample_data' => $sampleData,
                ],
            ],
            'total_tables' => 1,
            'total_rows' => $rowCount,
            'total_lines' => count($lines) + 1,
            'has_structure' => false,
            'headers' => $headers,
            'sample_data' => $sampleData,
        ];
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
