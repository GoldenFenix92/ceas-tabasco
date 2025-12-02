<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneTrash extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trash:prune';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Permanently delete items from trash older than the retention period';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();

        foreach ($users as $user) {
            $days = $user->trash_retention_days ?? 7;
            $cutoff = now()->subDays($days);

            $this->info("Pruning trash for user {$user->name} (Retention: {$days} days)...");

            // Prune Documents
            $documents = Document::onlyTrashed()
                ->where('user_id', $user->id)
                ->where('deleted_at', '<', $cutoff)
                ->get();

            foreach ($documents as $document) {
                if (Storage::exists($document->file_path)) {
                    Storage::delete($document->file_path);
                }
                $document->forceDelete();
                $this->info("Deleted document: {$document->title}");
            }

            // Prune Folders
            $folders = Folder::onlyTrashed()
                ->where('user_id', $user->id)
                ->where('deleted_at', '<', $cutoff)
                ->get();

            foreach ($folders as $folder) {
                $folder->forceDelete();
                $this->info("Deleted folder: {$folder->name}");
            }
        }

        $this->info('Trash pruning completed.');
    }
}
