<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MostPosts extends Model
{
    use HasFactory;
    
    protected $table = 'most_popular_posts';
    public $timestamps = false; 

    protected $fillable = [
        'timestamp',
        'group_id',
        
        'date_post',
        
        'likes',
        'reposts',
        'views',
        'comments',
        
        'audience_engagement',
        'audience_response',
        
        'vk_post',
        'hash',
        'name_metric',
    ];

}
