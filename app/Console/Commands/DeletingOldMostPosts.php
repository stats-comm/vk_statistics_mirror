<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;

use App\Services\Observability\TelegramNotifier;
use App\Services\Observability\LogLevel;

use Exception;
class DeletingOldMostPosts extends Command
{
    protected $signature = 'schedule:deleting_old_MostPosts';
    protected $description = 'Удаляет старые записи MostPosts';

    protected TelegramNotifier $notifier;

    public function __construct(TelegramNotifier $notifier)
    {
        $this->notifier = $notifier;
        parent::__construct(); // обязательно!
    }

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
