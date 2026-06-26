<?php

namespace App\Jobs;

use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProcessDatabaseBackup implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $format,
        public array $tables,
        public string $filename,
        public ?int $userId = null,
    ) {}

    public function handle(): void
    {
        if ($this->format === 'sql') {
            if (DB::getDriverName() !== 'mysql') {
                $this->fail(new \RuntimeException('SQL backup solo disponible con driver MySQL. Usa CSV para otros motores.'));
                return;
            }
            $this->backupSql();
        } else {
            $this->backupCsv();
        }
    }

    private function backupSql(): void
    {
        $content = "-- Database Backup\n";
        $content .= "-- Date: " . date('Y-m-d H:i:s') . "\n\n";
        $content .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($this->tables as $table) {
            $createTable = DB::select("SHOW CREATE TABLE `$table`");
            $createTableArray = (array) $createTable[0];
            $content .= "DROP TABLE IF EXISTS `$table`;\n";
            $content .= $createTableArray['Create Table'] . ";\n\n";

            $rows = DB::table($table)->get();
            $pdo = DB::getPdo();
            foreach ($rows as $row) {
                $row = (array) $row;
                $values = array_map(fn($v) => is_null($v) ? 'NULL' : $pdo->quote($v), $row);
                $content .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
            }
            $content .= "\n";
        }

        $content .= "SET FOREIGN_KEY_CHECKS=1;\n";
        Storage::put('backups/' . $this->filename . '.sql', $content);

        if ($this->userId) {
            Notification::make()
                ->title('Copia de seguridad completada')
                ->body("Backup {$this->filename}.sql creado correctamente.")
                ->success()
                ->sendToDatabase($this->userId);
        }
    }

    private function backupCsv(): void
    {
        $backupFolder = 'backups/' . $this->filename;
        Storage::makeDirectory($backupFolder);

        $filesCreated = 0;

        foreach ($this->tables as $table) {
            $rows = DB::table($table)->get();
            if ($rows->isEmpty()) {
                continue;
            }

            $csvData = fopen('php://temp', 'r+');
            fputcsv($csvData, array_keys((array) $rows[0]));
            foreach ($rows as $row) {
                fputcsv($csvData, (array) $row);
            }
            rewind($csvData);
            Storage::put($backupFolder . '/' . $table . '.csv', stream_get_contents($csvData));
            fclose($csvData);
            $filesCreated++;
        }

        $readme = "Backup CSV\n";
        $readme .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
        $readme .= "Tablas exportadas: {$filesCreated}\n\n";
        $readme .= "Archivos incluidos:\n";
        foreach (Storage::files($backupFolder) as $file) {
            $readme .= "- " . basename($file) . "\n";
        }
        Storage::put($backupFolder . '/README.txt', $readme);

        if ($this->userId) {
            Notification::make()
                ->title('Copia de seguridad completada')
                ->body("Backup CSV {$this->filename} creado con {$filesCreated} archivos.")
                ->success()
                ->sendToDatabase($this->userId);
        }
    }
}
