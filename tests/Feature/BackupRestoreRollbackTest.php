<?php

namespace Tests\Feature;

use App\Enums\ServiceCategory;
use App\Models\RawMaterial;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BackupRestoreRollbackTest extends TestCase
{
    public function test_sqlite_backup_restore_and_migration_rollback_cycle(): void
    {
        $tempDir = storage_path('framework/testing/backup_cycle');
        File::ensureDirectoryExists($tempDir);

        $tempDb = $tempDir.'/test_cindy.sqlite';
        $backupFile = $tempDir.'/snapshot.sqlite';
        File::delete([$tempDb, $tempDb.'.pre_restore.bak', $backupFile, $backupFile.'.sha256']);
        File::put($tempDb, '');

        $originalDb = config('database.connections.sqlite.database');

        try {
            config(['database.connections.sqlite.database' => $tempDb]);
            DB::purge('sqlite');
            DB::reconnect('sqlite');

            $this->assertSame(0, Artisan::call('migrate', ['--force' => true]));

            RawMaterial::create([
                'name' => 'Cup PP 16oz Uji Backup',
                'category' => ServiceCategory::CUP,
                'stock_qty' => 200,
                'min_stock' => 50,
                'unit' => 'pcs',
            ]);

            // 1. Backup with SHA-256 checksum
            $this->assertSame(0, Artisan::call('db:backup', ['--path' => $backupFile]));
            $this->assertFileExists($backupFile);
            $this->assertFileExists($backupFile.'.sha256');

            // 2. Simulate accidental data deletion
            RawMaterial::query()->delete();
            $this->assertSame(0, RawMaterial::count());

            // 3. Restore from verified backup
            $this->assertSame(0, Artisan::call('db:restore', ['file' => $backupFile]));
            $this->assertSame(1, RawMaterial::count());
            $this->assertSame('Cup PP 16oz Uji Backup', RawMaterial::first()?->name);

            // 4. Test migration rollback & re-migrate
            $this->assertSame(0, Artisan::call('migrate:rollback', ['--step' => 1, '--force' => true]));
            $this->assertSame(0, Artisan::call('migrate', ['--force' => true]));

            // 5. Test DB::transaction rollback on exception
            try {
                DB::transaction(function (): void {
                    RawMaterial::create([
                        'name' => 'Harus Ter-Rollback',
                        'category' => ServiceCategory::STIKER,
                        'stock_qty' => 10,
                        'min_stock' => 5,
                        'unit' => 'lembar',
                    ]);

                    throw new \RuntimeException('Simulasi kegagalan transaksi');
                });
            } catch (\RuntimeException) {
                // expected
            }

            $this->assertSame(1, RawMaterial::count());
        } finally {
            DB::purge('sqlite');
            config(['database.connections.sqlite.database' => $originalDb]);
            DB::reconnect('sqlite');
            File::deleteDirectory($tempDir);
        }
    }
}
