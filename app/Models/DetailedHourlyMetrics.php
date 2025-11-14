<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailedHourlyMetrics extends Model
{
    use HasFactory;
    protected $table = 'detailed_hourly_metrics';

    protected $fillable = [
        'group_id',
        'metric_date',
        'metric_hour',
        'subscribers',
        'posts',
        'likes',
        'views',
        'comments',
        'reposts',
        'engagement',
        'response',
    ];
}

