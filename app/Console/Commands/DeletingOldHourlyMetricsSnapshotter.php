<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Illuminate\Support\Facades\DB;
use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;
use Illuminate\Support\Facades\Log;
use Exception;

class DeletingOldHourlyMetricsSnapshotter extends Command
{
    protected $signature = 'schedule:deleting_old_hourly_metrics_snapshotter';
   protected $description = 'Command description';

    protected TelegramNotifier $notifier;

    public function __construct(TelegramNotifier $notifier)
    {
        $this->notifier = $notifier;
        parent::__construct(); 
    }

    public function handle()
    {
        try {
            $deleted = DB::table('hourly_metrics_snapshotter')
                ->where('snapshot_at', '<', now()->subDays(7))
                ->delete();

            $msg = "Удалено hourly_metrics_snapshotter: $deleted";
            $this->info($msg);
            Log::info($msg);
        } catch (Exception $e) {
            $msg = $e->getMessage();
            Log::info($msg);
            $this->notifier->notify(
                LogLevel::CRITICAL,
                $msg,
                ["msg" => $msg, "e_coded" => $e->getCode()],
            );
        }
    }
}
