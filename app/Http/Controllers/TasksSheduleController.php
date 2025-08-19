<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Group;
use App\Models\UsersGroups;
use Illuminate\Support\Carbon;


class TasksSheduleController extends Controller
{
    private $databaseName; 
    
    public function __construct(){
        $this->databaseName = env('DB_DATABASE');
    }   
    
    public function index() {
        $user = Auth::user();
        $user_id = $user->id;

        show_defects();
        
        $allowed_refresh_rate = $user->get_allowed_refresh_rate();

        $user_shedule = get_user_shedule($user->id);
        $list_shedule = [];
        foreach ($user_shedule as $group) {
            $name_group = $group->name;
            $time_shedules = (json_decode($group->update_shedule));
            
            $list_shedule[$name_group]['allowed_refresh_rate'] = $group->allowed_refresh_rate;
            foreach ($time_shedules as $time) {
                $db_time = Carbon::createFromFormat('H:i', $time);
                $user_time = $db_time->copy()->setTimezone($user->timezone)->format('H:i');

                $list_shedule[$name_group]['times'][$time] = $user_time;
            }
        }
        $notifications = $user->notifications()
            ->whereBetween('created_at', [now()->subDays(14), now()])
            ->get();

        foreach ($notifications as $key=>$notif) {
            $MSCTime = $notif->created_at;
            $UserTime = $MSCTime->copy()->setTimezone($user->timezone);
        
            $notifications[$key]->created_at = $UserTime;
        }
        
        return view('tasks', [
            'notifications' => $notifications,
            'list_shedule' => $list_shedule,
            'selected_timezone' => $user->timezone
        ]);
    }


    public function tasks_update (Request $request) {
        $user = Auth::user();
        $user_id = $user->id;
        
        $groups_shed = $request->schedule;
        
        
        if ($request->timezone != $user->timezone) {
            $user->timezone = $request->timezone;
            $user->save();
        }
        
        foreach ($groups_shed as $group_name => $group_shed) {
            foreach ($group_shed as $key=>$once_time) {
                $userTime = Carbon::createFromFormat('H:i', $once_time, $user->timezone);
                $moscowTime = $userTime->copy()->setTimezone('Europe/Moscow');
                $group_shed[$key] = $moscowTime->format('H:i');
            }
            asort($group_shed);
            $new_array = array_values($group_shed);
            $group = Group::where('name', $group_name)->first();
            $group_id = $group->id;

            $existing_record = UsersGroups::where("user_id", $user_id)->where("group_id", $group_id)->first();
            $existing_record->update_shedule = json_encode($new_array);
            $existing_record->save();
        }
        return redirect("tasks");
    }
}
