<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

class ImportShopDump extends Command
{
    protected $signature = 'shop:import-dump {--path=database/sql/vilab_shop_dump.sql : Path relative to base directory}';

    protected $description = 'Import the separated ViLab Shop SQL dump into the configured MySQL database';

    public function handle(): int
    {
        $path = base_path($this->option('path'));

        if (! File::exists($path)) {
            $this->error("SQL dump not found at: {$path}");
            return self::FAILURE;
        }

        if (DB::getDriverName() !== 'mysql') {
            $this->warn('shop:import-dump is intended for MySQL connections. Current driver: ' . DB::getDriverName());
        }

        $sql = File::get($path);

        try {
            $pdo = DB::connection()->getPdo();
            $pdo->exec('SET FOREIGN_KEY_CHECKS=0;');

            // Split statements safely on semicolon followed by newline
            $statements = preg_split("/;\r?\n/", $sql);
            $count = 0;

            foreach ($statements as $statement) {
                $stmt = trim($statement);
                if ($stmt === '' || str_starts_with($stmt, '--') || str_starts_with($stmt, '/*')) {
                    continue;
                }
                $pdo->exec($stmt);
                $count++;
            }

            $pdo->exec('SET FOREIGN_KEY_CHECKS=1;');
            $this->info("Successfully executed {$count} SQL statements from {$path}.");
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Failed to import SQL dump: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
