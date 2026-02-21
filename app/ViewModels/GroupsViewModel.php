<?php

namespace App\ViewModels;

use App\Services\Groups\GroupsService;
use App\Services\Schedules\UserSchedulesService;
use App\Services\NotificationService;

use App\Models\User;

class GroupsViewModel
{
    protected int $userId;
    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function toArray() {
        return [
            'selected_timezone'     => $this->user->timezone,
            'role_id'               => $this->user->role_id,
            'allowed_refresh_rate'  => $this->user->get_allowed_refresh_rate(),
            "allowed_number_days"   => $this->user->get_allowed_number_days(),
            
            'groups'                => app(GroupsService::class)->getUsersGroups($this->user->id),
            'notifications'         => app(NotificationService::class)->getUnread($this->user),  
            
            // 'list_shedule'          => app(UserSchedulesService::class)->getUserSchedule($this->user),
            // "ScheduledJobsLog"      => app(UserSchedulesService::class)->getUserJobLogs($this->user),
            
        ];
    }

}