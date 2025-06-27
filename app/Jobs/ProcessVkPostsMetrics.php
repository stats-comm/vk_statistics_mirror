<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessVkPostsMetrics implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct($screen_name, $vk_access_token, $id_group, $user_id, $interval_days)
    {
        $this->screen_name      = $screen_name;
        $this->vk_access_token  = $vk_access_token;
        $this->id_group         = $id_group;
        $this->user_id          = $user_id;
        $this->interval_days    = $interval_days;

        $this->databaseName    = env("DB_DATABASE");
    }

    public function get_id_group(): string
    {
        return $this->id_group;
    }

    public function get_interval_days(): string
    {
        return $this->interval_days;
    }

    public function handle(): void
    {
        //
    }
}
