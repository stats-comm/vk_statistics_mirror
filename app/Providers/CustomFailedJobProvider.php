<?php

namespace App\Providers;

use Illuminate\Queue\Failed\DatabaseFailedJobProvider;

class CustomFailedJobProvider extends DatabaseFailedJobProvider
{
    public function log($connection, $queue, $payload, $exception)
    {
        $payloadArray = json_decode($payload, true);
        
        // Извлекаем user_id из payload задачи
        $user_id = $payloadArray['data']['command']['user_id'] ?? null;

        return $this->getTable()->insertGetId([
            'connection' => $connection,
            'queue' => $queue,
            'payload' => $payload,
            'exception' => (string) $exception,
            'failed_at' => now(),
            'user_id' => $user_id, // Добавляем user_id
        ]);
    }
}