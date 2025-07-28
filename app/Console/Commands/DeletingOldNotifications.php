<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeletingOldNotifications extends Command
{

    protected $signature = 'schedule:deleting_old_notifications';

    protected $description = 'Command description';

    public function handle()
    {
        $deleted = DB::table('notifications')
            ->where('created_at', '<', now()->subDays(7))
            ->whereNotNull('read_at')
            ->delete();

        $this->info("Удалено уведомлений: $deleted");
        Log::info("Удалено уведомлений: $deleted");
        
    }

}