<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DatabaseBackupCommand extends Command
{
    protected $signature = 'db:backup {--path= : Target backup file path}';

    protected $description = 'Create a timestamped SQLite database backup with SHA-256 checksum';

    public function handle(): int
    {
        $dbPath = (string) config('database.connections.sqlite.database');

        if ($dbPath === '' || $dbPath === ':memory:' || ! File::exists($dbPath)) {
            $this->error("SQLite database file not found: {$dbPath}");

            return self::FAILURE;
        }

        $target = (string) ($this->option('path') ?: storage_path('app/backups/backup_'.now()->format('Ymd_His').'.sqlite'));
        File::ensureDirectoryExists(dirname($target));

        if (! File::copy($dbPath, $target)) {
            $this->error("Failed to copy database to {$target}");

            return self::FAILURE;
        }

        $checksum = hash_file('sha256', $target);
        File::put($target.'.sha256', $checksum.PHP_EOL);

        $this->info("Backup created: {$target}");
        $this->line("SHA-256: {$checksum}");

        return self::SUCCESS;
    }
}
