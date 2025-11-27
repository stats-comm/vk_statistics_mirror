<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewDetailedHourlyMetrics extends Model
{
    use HasFactory;
    protected $table = 'new_detailed_hourly_metrics';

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
    ];}
