<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeletingOldMetricsPosts extends Command
{

    protected $signature = 'schedule:deleting_old_metrics_posts';

    protected $description = 'Command description';

    public function handle()
    {
        $deleted = DB::table('vk_posts_metrics')
            ->where('datetime_recording', '<', now()->subDays(31))
            ->delete();

        $this->info("Удалено метрик постов: $deleted");
        Log::info("Удалено метрик постов: $deleted");
        
    }

}