<?php

namespace App\Console\Commands;

use App\Models\BackupMonitoring;
use Illuminate\Console\Command;
use Spatie\Backup\Commands\BackupCommand;
use Carbon\Carbon;

class BackupRunCommand extends Command
{
    protected $signature = 'backup:run';
    protected $description = 'Run backup (daily)';

    public function handle()
    {
        $start = Carbon::now();
        $backup = BackupMonitoring::create([
            'backup_name' => 'daily-backup-' . $start->format('Y-m-d'),
            'status' => 'running',
            'started_at' => $start,
        ]);

        try {
            $this->call(BackupCommand::class);
            $backup->update([
                'status' => 'success',
                'finished_at' => Carbon::now(),
                'message' => 'Backup completed successfully',
            ]);
            $this->info('Backup completed!');
        } catch (\Throwable $e) {
            $backup->update([
                'status' => 'failed',
                'finished_at' => Carbon::now(),
                'message' => $e->getMessage(),
            ]);
            $this->error('Backup failed: ' . $e->getMessage());
        }
    }
}
