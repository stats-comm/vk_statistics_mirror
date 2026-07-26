<?php

namespace App\Console\Commands;

use App\Jobs\CollectGroupMetricsJob;
use Illuminate\Support\Facades\Crypt;

use App\Models\User;
use Illuminate\Console\Command;

class Test_GetToken extends Command
{
    protected $signature = 'schedule:get_token {user_id}';

    protected $description = 'Command description';

    public function handle()
    {
        $this->info('Запуск тестового job-а...');

        $user_id = 9;
        $user = User::find($user_id);
        
        $token = Crypt::decrypt($user->vk_access_token);

        $this->info($token);
        return $token;

    }
}
