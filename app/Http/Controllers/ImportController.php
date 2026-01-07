<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExampleItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ImportController extends Controller
{
    public function downloadPdf($tableName)
    {
        if (!Schema::hasTable($tableName)) {
            return redirect()->back()->with('error', "La tabla '$tableName' no existe.");
        }

        $allColumns = Schema::getColumnListing($tableName);
        $columns = array_filter($allColumns, function ($col) {
            return !in_array($col, ['id', 'created_at', 'updated_at']);
        });

        $tableData = DB::table($tableName)->orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('reports.pdf', compact('tableName', 'columns', 'tableData'));
        $pdf->setPaper('letter', 'landscape');

        return $pdf->stream("reporte_{$tableName}.pdf");
    }
    public function index(Request $request)
    {
        // Leer historial de tablas importadas
        $historyFile = 'imported_tables.json';
        $tables = Storage::exists($historyFile) ? json_decode(Storage::get($historyFile), true) : [];
        sort($tables);

        $search = $request->query('table');
        $selectedTable = null;
        $tableData = null;
        $columns = [];
        $suggestions = [];

        if ($search) {
            // 1. Búsqueda exacta en historial
            if (in_array($search, $tables) && Schema::hasTable($search)) {
                $selectedTable = $search;
            }
            // 2. Búsqueda exacta en Base de Datos (para tablas antiguas o creadas externamente)
            elseif (Schema::hasTable($search)) {
                $selectedTable = $search;
            } else {
                // 3. Búsqueda parcial en historial
                $matches = array_filter($tables, function ($t) use ($search) {
                    return stripos($t, $search) !== false;
                });

                if (count($matches) === 1) {
                    $selectedTable = reset($matches);
                } elseif (count($matches) > 1) {
                    $suggestions = $matches;
                }
            }
        }

        if ($selectedTable && Schema::hasTable($selectedTable)) {
            $allColumns = Schema::getColumnListing($selectedTable);

            // Filtrar columnas: Ocultar ID y timestamps
            $columns = array_filter($allColumns, function ($col) {
                return !in_array($col, ['id', 'created_at', 'updated_at']);
            });

            // Ordenar por ID ascendente para que los nuevos registros aparezcan al final
            $tableData = DB::table($selectedTable)->orderBy('id', 'asc')->paginate(15);
        }

        return view('import-demo', compact('tables', 'selectedTable', 'tableData', 'columns', 'suggestions', 'search'));
    }

    public function analyze(Request $request)
    {
        // ... (analyze method remains unchanged or can be removed if unused) ...
        // Keeping it for now as it doesn't hurt
        return redirect()->route('import.index');
    }

    public function process(Request $request)
    {
        // ... (process method remains unchanged or can be removed if unused) ...
        return redirect()->route('import.index');
    }

    public function processPaste(Request $request)
    {
        $request->validate([
            'import_mode' => 'required|in:create,append',
            'pasted_data' => 'required|string',
        ]);

        $mode = $request->import_mode;
        $dataRaw = $request->pasted_data;
        $tableName = '';
        $columns = [];
        $ignoreFirstCol = $request->has('ignore_first_col') && $mode === 'append';

        if ($mode === 'create') {
            $request->validate([
                'new_table_name' => 'required|string|max:64',
                'pasted_headers' => 'required|string',
            ]);

            $tableName = Str::snake($request->new_table_name);
            if (Schema::hasTable($tableName)) {
                return redirect()->route('import.index')->with('error', "La tabla '$tableName' ya existe. Por favor elige otro nombre.");
            }

            // Procesar encabezados
            $headers = explode("\t", trim(str_replace("\r", "", $request->pasted_headers)));
            foreach ($headers as $index => $header) {
                // Sanitizar el encabezado para crear un nombre de columna válido
                $sanitized = $header ? $this->sanitizeColumnName(trim($header)) : "columna_" . ($index + 1);

                // Asegurar que el nombre sea único
                $originalSlug = $sanitized;
                $counter = 1;
                while (in_array($sanitized, $columns)) {
                    $sanitized = $originalSlug . '_' . $counter++;
                }
                $columns[$index] = $sanitized;
            }

            // Crear tabla
            Schema::create($tableName, function ($table) use ($columns) {
                $table->id();
                foreach ($columns as $col) {
                    $table->text($col)->nullable();
                }
                $table->timestamps();
            });

        } else { // Append Mode
            $request->validate([
                'target_table' => 'required|string',
            ]);

            $tableName = $request->target_table;
            if (!Schema::hasTable($tableName)) {
                return redirect()->route('import.index')->with('error', "La tabla '$tableName' no existe.");
            }

            // Obtener columnas existentes (excluyendo id y timestamps)
            $allColumns = Schema::getColumnListing($tableName);
            $columns = array_values(array_filter($allColumns, function ($col) {
                return !in_array($col, ['id', 'created_at', 'updated_at']);
            }));
        }

        // Preparar lógica de consecutivos (solo en Append y si hay columnas)
        $consecutiveCol = $columns[0] ?? null;
        $currentMax = 0;
        if ($mode === 'append' && $consecutiveCol) {
            // Intentar obtener el máximo como número
            $currentMax = DB::table($tableName)->max(DB::raw('CAST(' . $consecutiveCol . ' AS UNSIGNED)')) ?? 0;
        }

        // Procesar datos
        $rows = explode("\n", str_replace("\r", "", $dataRaw));

        $count = 0;
        $insertChunk = [];

        foreach ($rows as $rowLine) {
            if (trim($rowLine) === '')
                continue;

            $cells = explode("\t", $rowLine);

            $insertData = [
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Manejo especial para la primera columna (Consecutivo)
            if ($consecutiveCol) {
                $shouldGenerate = false;

                if ($ignoreFirstCol) {
                    // Si ignoramos, quitamos el primer dato de cells y forzamos generación
                    if (!empty($cells))
                        array_shift($cells);
                    $shouldGenerate = true;
                } elseif (empty($cells[0]) || trim($cells[0]) === '') {
                    // Si no ignoramos pero viene vacío, generamos
                    $shouldGenerate = true;
                }

                if ($shouldGenerate) {
                    $currentMax++;
                    $insertData[$consecutiveCol] = str_pad($currentMax, 3, '0', STR_PAD_LEFT);
                } else {
                    // Usar el valor que viene (limpiándolo)
                    $insertData[$consecutiveCol] = $this->cleanValue(trim($cells[0]));
                }
            }

            // Mapear el resto de columnas
            // Si ignoreFirstCol es true, cells ya fue desplazado (shift), así que cells[0] ahora corresponde a columns[1]
            // Si NO ignoreFirstCol: cells[0] ya se usó para consecutiveCol, así que seguimos con columns[1] usando cells[1]

            $startIndex = 1; // Empezamos desde la segunda columna

            for ($i = $startIndex; $i < count($columns); $i++) {
                $colName = $columns[$i];

                // Índice en cells:
                // Si ignoreFirstCol: cells[0] es la columna 1. Así que index = $i - 1.
                // Si NO ignoreFirstCol: cells[1] es la columna 1. Así que index = $i.
                $cellIndex = $ignoreFirstCol ? ($i - 1) : $i;

                $value = isset($cells[$cellIndex]) ? trim($cells[$cellIndex]) : null;

                if ($value !== null && $value !== '') {
                    $insertData[$colName] = $this->cleanValue($value);
                } else {
                    $insertData[$colName] = null;
                }
            }

            $insertChunk[] = $insertData;
            $count++;

            if (count($insertChunk) >= 100) {
                DB::table($tableName)->insert($insertChunk);
                $insertChunk = [];
            }
        }

        if (!empty($insertChunk)) {
            DB::table($tableName)->insert($insertChunk);
        }

        // Registrar en historial si es nuevo
        if ($mode === 'create') {
            $historyFile = 'imported_tables.json';
            $history = Storage::exists($historyFile) ? json_decode(Storage::get($historyFile), true) : [];
            if (!in_array($tableName, $history)) {
                $history[] = $tableName;
                Storage::put($historyFile, json_encode($history));
            }
        }

        $msg = $mode === 'create'
            ? "Tabla '$tableName' creada exitosamente con $count registros."
            : "Se han anexado $count registros a la tabla '$tableName'.";

        return redirect()->route('import.index', ['table' => $tableName])->with('success', $msg);
    }

    /**
     * Sanitize column name for MySQL compatibility
     */
    private function sanitizeColumnName($name)
    {
        // Remove quotes and special characters
        $name = str_replace(['"', "'", '`'], '', $name);

        // Convert to lowercase
        $name = mb_strtolower($name, 'UTF-8');

        // Replace spaces, dots, and special chars with underscores
        $name = preg_replace('/[^a-z0-9_]/', '_', $name);

        // Remove consecutive underscores
        $name = preg_replace('/_+/', '_', $name);

        // Remove leading/trailing underscores
        $name = trim($name, '_');

        // Ensure it doesn't start with a number
        if (preg_match('/^[0-9]/', $name)) {
            $name = 'col_' . $name;
        }

        // Limit length to 64 characters (MySQL limit)
        $name = substr($name, 0, 64);

        // Fallback if empty
        return $name ?: 'columna';
    }

    private function cleanValue($value)
    {
        // 1. Convertir a Mayúsculas
        $value = mb_strtoupper($value, 'UTF-8');

        // 2. Detectar y Formatear Fechas (dd/mm/yyyy o dd-mm-yyyy -> yyyy-mm-dd)
        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $value, $matches)) {
            return "{$matches[3]}-" . str_pad($matches[2], 2, '0', STR_PAD_LEFT) . "-" . str_pad($matches[1], 2, '0', STR_PAD_LEFT);
        }

        // 3. Detectar y Limpiar Números (Moneda o con comas)
        // Si parece un número (ej: $1,200.50 o 1,000), quitar $ y ,
        if (preg_match('/^[\$]?\s*-?[\d,]+(\.\d+)?$/', $value)) {
            // Verificar si realmente es un número al quitar caracteres
            $cleanNum = str_replace(['$', ','], '', $value);
            if (is_numeric($cleanNum)) {
                return $cleanNum;
            }
        }

        return $value;
    }

    public function dashboard()
    {
        $historyFile = 'imported_tables.json';
        $tables = Storage::exists($historyFile) ? json_decode(Storage::get($historyFile), true) : [];
        sort($tables);
        return view('reports.index', compact('tables'));
    }

    public function fetchTable($tableName)
    {
        if (!Schema::hasTable($tableName)) {
            return '<div class="alert alert-danger">La tabla no existe.</div>';
        }

        $allColumns = Schema::getColumnListing($tableName);
        $columns = array_filter($allColumns, function ($col) {
            return !in_array($col, ['id', 'created_at', 'updated_at']);
        });

        $tableData = DB::table($tableName)->orderBy('id', 'asc')->get(); // Get all data for modal

        // Render HTML table with edit/delete actions
        $html = '<div class="table-responsive">';
        $html .= '<table class="table table-sm table-bordered table-striped table-hover align-middle">';
        $html .= '<thead class="table-dark"><tr>';
        $html .= '<th>#</th>';
        foreach ($columns as $col) {
            $html .= '<th>' . str_replace('_', ' ', strtoupper($col)) . '</th>';
        }
        $html .= '<th>ACCIONES</th>';
        $html .= '</tr></thead><tbody>';

        foreach ($tableData as $row) {
            $html .= '<tr id="row-' . $row->id . '">';
            $html .= '<td class="text-muted small">' . $row->id . '</td>';
            foreach ($columns as $col) {
                $html .= '<td data-column="' . $col . '">' . ($row->$col ?? '---') . '</td>';
            }
            $html .= '<td class="text-nowrap">';
            $html .= '<button class="btn btn-sm btn-outline-primary me-1" onclick="editRow(\'' . $tableName . '\', ' . $row->id . ')">';
            $html .= '<i class="bi bi-pencil"></i></button>';
            $html .= '<button class="btn btn-sm btn-outline-danger" onclick="deleteRow(\'' . $tableName . '\', ' . $row->id . ')">';
            $html .= '<i class="bi bi-trash"></i></button>';
            $html .= '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table></div>';

        return $html;
    }

    public function updateRow(Request $request, $tableName)
    {
        $id = $request->id;
        $data = $request->except(['_token', '_method', 'id']);

        if (!Schema::hasTable($tableName)) {
            return response()->json(['success' => false, 'message' => "La tabla '$tableName' no existe."], 404);
        }

        DB::table($tableName)->where('id', $id)->update($data);

        return response()->json(['success' => true, 'message' => 'Fila actualizada correctamente.']);
    }

    public function deleteRow(Request $request, $tableName)
    {
        $id = $request->id;

        if (!Schema::hasTable($tableName)) {
            return response()->json(['success' => false, 'message' => "La tabla '$tableName' no existe."], 404);
        }

        DB::table($tableName)->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Fila eliminada correctamente.']);
    }

    public function renameTable(Request $request)
    {
        $request->validate([
            'old_name' => 'required|string',
            'new_name' => 'required|string|max:64'
        ]);

        $oldName = $request->old_name;
        $newName = Str::snake($request->new_name);

        if ($newName === $oldName) {
            return redirect()->back()->with('error', 'El nuevo nombre es igual al anterior.');
        }

        // Renombrar físicamente la tabla si existe
        if (Schema::hasTable($oldName)) {
            if (Schema::hasTable($newName)) {
                return redirect()->back()->with('error', "La tabla '$newName' ya existe.");
            }
            Schema::rename($oldName, $newName);
        }

        // Actualizar historial
        $historyFile = 'imported_tables.json';
        if (Storage::disk('local')->exists($historyFile)) {
            $history = json_decode(Storage::disk('local')->get($historyFile), true);
            $key = array_search($oldName, $history);
            if ($key !== false) {
                $history[$key] = $newName;
                Storage::disk('local')->put($historyFile, json_encode($history));
            }
        }

        return redirect()->route('reports.index')->with('success', "Tabla renombrada a '$newName' correctamente.");
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'table_name' => 'required|string'
        ]);

        $tableName = $request->table_name;
        $protectedTables = ['users', 'migrations', 'password_resets', 'failed_jobs', 'personal_access_tokens', 'sessions'];

        if (in_array($tableName, $protectedTables)) {
            return redirect()->route('reports.index')->with('error', "No puedes eliminar la tabla del sistema '$tableName'.");
        }

        // Eliminar físicamente si existe
        if (Schema::hasTable($tableName)) {
            Schema::drop($tableName);
        }

        // SIEMPRE eliminar del historial, incluso si la tabla no existe en DB
        $historyFile = 'imported_tables.json';
        if (Storage::disk('local')->exists($historyFile)) {
            $history = json_decode(Storage::disk('local')->get($historyFile), true);
            $history = array_values(array_diff($history, [$tableName]));
            Storage::disk('local')->put($historyFile, json_encode($history));
        }

        return redirect()->back()->with('success', "El reporte '$tableName' ha sido eliminado correctamente.");
    }
}
