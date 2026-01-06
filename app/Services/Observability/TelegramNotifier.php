<?php

namespace App\Services\Observability;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Throwable;

class TelegramNotifier  
{
    protected $endpoint;

    public function __construct(
        protected string $token,
        protected string $chatId
    ) {
        $this->endpoint = "https://api.telegram.org/bot{$this->token}/sendMessage";
    }

    public function notify(
        LogLevel $level,
        string $message,
        array $context = [],
        ?int $groupId = null
    ): void {
        if (!$this->shouldLog($level, $groupId)) {
            return;
        }

        try {
            Http::timeout(3)
                ->post($this->endpoint, [
                    'chat_id' => $this->chatId,
                    'text' => $this->formatMessage($level, $message, $context),
                    'parse_mode' => 'HTML',
                ])
                ->throw();
        } catch (Throwable $e) {
            Log::warning('Telegram notification failed', [
                'exception' => $e,
            ]);
        }
    }

    protected function shouldLog(LogLevel $level, ?int $groupId): bool
    {
        if (!config('observability.telegram.enabled')) {
            return false;
        }

        // Верификационный режим
        if (config('observability.telegram.mode') === 'verify') {
            if ($groupId === null) {
                return false;
            }

            if (!in_array(
                $groupId,
                config('observability.telegram.group_whitelist'),
                true
            )) {
                return false;
            }
        }

        // В проде можно фильтровать по уровням
        if (config('observability.telegram.mode') === 'prod') {
            return in_array($level, [
                LogLevel::WARNING,
                LogLevel::CRITICAL,
            ], true);
        }

        return true;
    }

    protected function formatMessage(
        LogLevel $level,
        string $message,
        array $context
    ): string {
        $lines = [];

        $lines[] = match ($level) {
            LogLevel::INFO => 'ℹ️ <b>INFO</b>',
            LogLevel::WARNING => '⚠️ <b>WARNING</b>',
            LogLevel::CRITICAL => '🔥 <b>CRITICAL</b>',
        };

        $lines[] = $message;

        if (!empty($context)) {
            $lines[] = '';
            $lines[] = '<pre>' . json_encode(
                $context,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            ) . '</pre>';
        }

        return implode("\n", $lines);
    }
}
