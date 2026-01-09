<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HourlyMetricsSnapshotter extends Model
{
    use HasFactory;
    protected $table = 'hourly_metrics_snapshotter';

    protected $fillable = [
        'group_id',
        'snapshot_at',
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
