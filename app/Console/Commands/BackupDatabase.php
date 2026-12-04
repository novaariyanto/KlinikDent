<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature = 'app:backup';

    protected $description = 'Backup database memakai Spatie Laravel Backup';

    public function handle(): int
    {
        return $this->call('backup:run', [
            '--only-db' => true,
            '--disable-notifications' => true,
        ]);
    }
}
