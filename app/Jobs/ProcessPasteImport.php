<?php

namespace App\Jobs;

use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProcessPasteImport implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $mode,
        public string $dataRaw,
        public string $tableName,
        public array $columns,
        public bool $ignoreFirstCol,
        public bool $isNewTable,
        public ?int $userId = null,
    ) {}

    public function handle(): void
    {
        if ($this->isNewTable) {
            Schema::create($this->tableName, function ($table) {
                $table->id();
                foreach ($this->columns as $col) {
                    $table->text($col)->nullable();
                }
                $table->timestamps();
            });
        }

        $consecutiveCol = $this->columns[0] ?? null;
        $currentMax = 0;
        if ($this->mode === 'append' && $consecutiveCol) {
            $columnList = Schema::getColumnListing($this->tableName);
            if (in_array($consecutiveCol, $columnList, true)) {
                $currentMax = DB::table($this->tableName)
                    ->whereNotNull($consecutiveCol)
                    ->max(DB::raw('CAST(' . $consecutiveCol . ' AS ' . (DB::getDriverName() === 'sqlite' ? 'INTEGER' : 'UNSIGNED') . ')')) ?? 0;
            }
        }

        $rows = explode("\n", str_replace("\r", '', $this->dataRaw));
        $insertChunk = [];

        foreach ($rows as $rowLine) {
            if (trim($rowLine) === '') {
                continue;
            }

            $cells = explode("\t", $rowLine);
            $insertData = [
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($consecutiveCol) {
                $shouldGenerate = false;
                if ($this->ignoreFirstCol) {
                    if (!empty($cells)) {
                        array_shift($cells);
                    }
                    $shouldGenerate = true;
                } elseif (empty($cells[0]) || trim($cells[0]) === '') {
                    $shouldGenerate = true;
                }

                if ($shouldGenerate) {
                    $currentMax++;
                    $insertData[$consecutiveCol] = str_pad($currentMax, 3, '0', STR_PAD_LEFT);
                } else {
                    $insertData[$consecutiveCol] = $this->cleanValue(trim($cells[0]));
                }
            }

            $startIndex = 1;
            for ($i = $startIndex; $i < count($this->columns); $i++) {
                $cellIndex = $this->ignoreFirstCol ? ($i - 1) : $i;
                $value = isset($cells[$cellIndex]) ? trim($cells[$cellIndex]) : null;
                $insertData[$this->columns[$i]] = ($value !== null && $value !== '')
                    ? $this->cleanValue($value)
                    : null;
            }

            $insertChunk[] = $insertData;

            if (count($insertChunk) >= 100) {
                DB::table($this->tableName)->insert($insertChunk);
                $insertChunk = [];
            }
        }

        if (!empty($insertChunk)) {
            DB::table($this->tableName)->insert($insertChunk);
        }

        if ($this->isNewTable) {
            $historyFile = 'imported_tables.json';
            $history = Storage::exists($historyFile)
                ? json_decode(Storage::get($historyFile), true)
                : [];
            if (!in_array($this->tableName, $history)) {
                $history[] = $this->tableName;
                Storage::put($historyFile, json_encode($history));
            }
        }

        if ($this->userId) {
            Notification::make()
                ->title('Importación completada')
                ->body("Datos pegados importados a la tabla {$this->tableName}.")
                ->success()
                ->sendToDatabase($this->userId);
        }
    }

    private function cleanValue(string $value): string
    {
        $value = preg_replace('/^["\']|["\']$/', '', trim($value));
        $value = str_replace(['&nbsp;', "\xC2\xA0"], ' ', $value);
        return preg_replace('/\s+/', ' ', $value);
    }
}
