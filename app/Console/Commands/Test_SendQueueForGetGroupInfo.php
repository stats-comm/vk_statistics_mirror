<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Jobs\getDetailedHourlyMetrics;
use App\Jobs\CollectGroupMetricsJob;
use App\Jobs\CollectGroupInfoJob;

class Test_SendQueueForGetGroupInfo extends Command
{
    protected $signature = 'schedule:SendQueueForGetGroupInfo';
    protected $description = 'Command description';

    public function handle()
    {
        // $screen = $this->argument('screen_name');
        // $token = $this->argument('vk_token');
        // $group  = $this->argument('group_id');
        // $user   = $this->argument('user_id');
         
        $user_id  = 9;
        $token  = "vk1.a.lTNiYbjNXfP5GfTJ9XhDEfYcvTLF-skpj-611XtB2ejNOrQHkIKw3v1jcnkA5QrOTD9shQc8XLQBpdZMHBIO-d31_HjtOx7MCNFLfHMGqAUyPGiV7PodgNN9OTBLLOCfGWONM6RDf3UxLS4lAubRxSAp22_CM0UG0NPsBxIiQSygiF37BmW4_Fm7X7LRQKk8BcTkENSwR8loFgPVAcJ_tw";

        $screen = "smorodina_studio";
        $group_id = 57;
             
        
        $this->info("Запуск тестового job-а...");
        
        $res = app()->call([new CollectGroupInfoJob($screen, $token, $group_id, $user_id), 'handle']);

        $this->info($res);
        $this->info("Job выполнен успешно");
        return 0;

    }
}
