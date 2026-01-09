<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

use Exception;

class Deleting_old_MostPosts extends Command
{
    protected $signature = 'schedule:deleting_old_MostPosts';

    protected $description = 'Command description';

    public function __construct(
        protected TelegramNotifier $notifier,
    ) {}

    public function handle()
    {
        try {
            $deleted = DB::table('most_popular_posts')
                ->where('timestamp', '<', now()->subDays(7))
                ->delete();

            $msg = "Удалено most_popular_posts: $deleted";
        
            $this->info($msg);

        } catch (Exception $e) {
            $msg = $e->getMessage();

            $this->notifier->notify(
                LogLevel::CRITICAL,
                $msg,
                ["msg" => $msg, "e_coded" => $e->getCode()],
            );
        
        } 

        
        
    }
}
