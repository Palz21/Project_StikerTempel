<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DatabaseRestoreCommand extends Command
{
    protected $signature = 'db:restore {file : Path to SQLite backup file}';

    protected $description = 'Verify SHA-256 checksum and restore SQLite database from backup';

    public function handle(): int
    {
        $backupFile = (string) $this->argument('file');
        $dbPath = (string) config('database.connections.sqlite.database');

        if (! File::exists($backupFile)) {
            $this->error("Backup file not found: {$backupFile}");

            return self::FAILURE;
        }

        if ($dbPath === '' || $dbPath === ':memory:') {
            $this->error("Invalid SQLite target database path: {$dbPath}");

            return self::FAILURE;
        }

        $checksumFile = $backupFile.'.sha256';
        if (File::exists($checksumFile)) {
            $expected = trim((string) File::get($checksumFile));
            $actual = (string) hash_file('sha256', $backupFile);
            if (! hash_equals($expected, $actual)) {
                $this->error('Checksum mismatch! Restore aborted to protect database integrity.');

                return self::FAILURE;
            }
        }

        DB::purge('sqlite');

        if (File::exists($dbPath)) {
            File::copy($dbPath, $dbPath.'.pre_restore.bak');
        }

        if (! File::copy($backupFile, $dbPath)) {
            $this->error("Failed to restore database from {$backupFile}");

            return self::FAILURE;
        }

        DB::reconnect('sqlite');
        $this->info("Database restored cleanly from: {$backupFile}");

        return self::SUCCESS;
    }
}
