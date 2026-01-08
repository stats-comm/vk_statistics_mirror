<?php

namespace App\Services\Metrics;

use Carbon\Carbon;

class MetricsContext
{
    public function __construct(
        public int $userId,
        public int $groupId,
        public int $subscribers,
        public Carbon $now,
        public array $posts
    ) {}
}
