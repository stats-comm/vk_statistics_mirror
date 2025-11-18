<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyMetrics extends Model
{
    use HasFactory;
    
    protected $table = 'weekly_metrics';
    public $timestamps = false; 

    protected $fillable = [
        'aggregated_at',
        'updated_at',
        'group_id',
        
        'week_start',
        'week_end',
        'metric_hour',

        'subscribers',
        'posts',

        'likes',
        'reposts',
        'views',
        'comments',
        'engagement',
        'response',
    ];


}
