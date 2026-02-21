<?php 

namespace App\Services\Schedules;

use App\Models\ScheduledJobsLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

use App\Repositories\SheduleRepository;

use App\Models\User;

class UserSchedulesService
{
    public function __construct(protected SheduleRepository $repository) {}

    public function getUserSchedule(User $user)
    {

        $userSchedule = $this->repository->getUserShedules($user->id);

        $list = [];
        foreach ($userSchedule as $group) {
            $times = json_decode($group->update_shedule, true);
            $list[$group->name]['link'] = $group->link;
            foreach ($times as $time) {
                $dbTime = Carbon::createFromFormat('H:i', $time);
                $list[$group->name]['times'][$time] = $dbTime->setTimezone($user->timezone)->format('H:i');
            }
        }
        return $list;
    }

    public function getUserJobLogs($user)
    {
        $jobs = ScheduledJobsLog::query()
            ->leftJoin('groups', 'groups.id', '=', 'scheduled_jobs_log.group_id')
            ->where('user_id', $user->id)
            ->where('updated_at', '>',Carbon::now()->subDays(7)->format("Y-m-d H:i"))
            ->whereNotIn('status', ['pending', 'new'])
            ->select('scheduled_jobs_log.*', 'groups.name', 'groups.link')
            ->orderByDesc('shedule_for')
            ->get();

        return $jobs->map(function ($job) use ($user) {
            $job->user_updated_at = Carbon::parse($job->updated_at)->setTimezone($user->timezone);
            $job->user_shedule_for = Carbon::parse($job->shedule_for)->setTimezone($user->timezone);
            return $job;
        })->toArray();
    }
}