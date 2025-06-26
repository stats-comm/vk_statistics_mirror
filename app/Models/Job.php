<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'group_id',
        'queue'
    ];

    public static function exists($user_id, $group_id, $queue)
    {   
        // можно реализовать в миддлвейере   
        $existingJobs = self::where('user_id', $user_id)
            ->where('queue', $queue)
            ->select('user_id', 'payload', 'queue')
            ->get();
        foreach ( $existingJobs as $local_job ) {
            
            $params = unserialize(json_decode($local_job->payload, true)['data']["command"]);

            if ( $params->get_id_group() == $group_id && $params->user_id == $user_id ) {
                // существует
                return true;
            } else {
                // нет 
                return false;
            }
        }

        return false;
    }
}
