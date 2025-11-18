<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyMetrics extends Model
{
    use HasFactory;
    
    protected $table = 'monthly_metrics';
    public $timestamps = false; 

    protected $fillable = [
        'aggregated_at',
        'updated_at',
        'group_id',
        
        'month',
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
