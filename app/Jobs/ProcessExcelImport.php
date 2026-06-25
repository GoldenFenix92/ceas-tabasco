<?php

namespace App\Jobs;

use App\Imports\DatosImport;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Maatwebsite\Excel\Facades\Excel;

class ProcessExcelImport implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $filePath,
        public string $originalName,
        public int $headerRows,
        public array $sheetNames,
        public ?int $userId = null,
    ) {}

    public function handle(): void
    {
        try {
            Excel::import(
                new DatosImport($this->headerRows, $this->originalName, $this->sheetNames),
                $this->filePath
            );

            if ($this->userId) {
                Notification::make()
                    ->title('Importación completada')
                    ->body("El archivo {$this->originalName} se importó correctamente.")
                    ->success()
                    ->sendToDatabase($this->userId);
            }
        } catch (\Throwable $e) {
            if ($this->userId) {
                Notification::make()
                    ->title('Error en importación')
                    ->body("El archivo {$this->originalName} falló: {$e->getMessage()}")
                    ->danger()
                    ->sendToDatabase($this->userId);
            }

            throw $e;
        }
    }
}
