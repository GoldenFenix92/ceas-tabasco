<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$logFile = __DIR__ . '/fix_log_internal.txt';
file_put_contents($logFile, "Starting Database Schema Fix...\n");

function logMsg($msg)
{
    global $logFile;
    echo $msg;
    file_put_contents($logFile, $msg, FILE_APPEND);
}

try {
    require __DIR__ . '/vendor/autoload.php';

    $app = require_once __DIR__ . '/bootstrap/app.php';

    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

    $kernel->bootstrap();

    // Fix Folders
    logMsg("Checking 'folders' table...\n");
    if (Schema::hasTable('folders')) {
        if (!Schema::hasColumn('folders', 'deleted_at')) {
            logMsg(" - Adding 'deleted_at' column to 'folders'...\n");
            try {
                DB::statement("ALTER TABLE folders ADD COLUMN deleted_at TIMESTAMP NULL");
                logMsg(" - Success.\n");
            } catch (\Exception $e) {
                logMsg(" - Error: " . $e->getMessage() . "\n");
            }
        } else {
            logMsg(" - 'deleted_at' column already exists.\n");
        }
    } else {
        logMsg(" - Error: 'folders' table does not exist.\n");
    }

    // Fix Documents
    logMsg("Checking 'documents' table...\n");
    if (Schema::hasTable('documents')) {
        if (!Schema::hasColumn('documents', 'deleted_at')) {
            logMsg(" - Adding 'deleted_at' column to 'documents'...\n");
            try {
                DB::statement("ALTER TABLE documents ADD COLUMN deleted_at TIMESTAMP NULL");
                logMsg(" - Success.\n");
            } catch (\Exception $e) {
                logMsg(" - Error: " . $e->getMessage() . "\n");
            }
        } else {
            logMsg(" - 'deleted_at' column already exists.\n");
        }
    } else {
        logMsg(" - Error: 'documents' table does not exist.\n");
    }

    // Fix Users
    logMsg("Checking 'users' table...\n");
    if (Schema::hasTable('users')) {
        if (!Schema::hasColumn('users', 'trash_retention_days')) {
            logMsg(" - Adding 'trash_retention_days' column to 'users'...\n");
            try {
                DB::statement("ALTER TABLE users ADD COLUMN trash_retention_days INT DEFAULT 7 AFTER email");
                logMsg(" - Success.\n");
            } catch (\Exception $e) {
                logMsg(" - Error: " . $e->getMessage() . "\n");
            }
        } else {
            logMsg(" - 'trash_retention_days' column already exists.\n");
        }
    } else {
        logMsg(" - Error: 'users' table does not exist.\n");
    }

    logMsg("Database Schema Fix Completed.\n");

} catch (\Throwable $e) {
    logMsg("Fatal Error: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n");
}
