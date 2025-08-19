<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduledJobsLog extends Model
{
    protected $table = 'scheduled_jobs_log';
    protected $fillable = ['group_id', 'user_id', 'task_type', 'shedule_for', 'executed_at', 'status', 'comment', 'updated_at'];
}
