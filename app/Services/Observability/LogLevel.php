<?php

namespace App\Services\Observability;

enum LogLevel: string
{
    case INFO = 'INFO';
    case WARNING = 'WARNING';
    case CRITICAL = 'CRITICAL';
}
