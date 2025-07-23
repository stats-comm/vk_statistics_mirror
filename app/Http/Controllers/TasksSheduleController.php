<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Group;
use App\Models\Users_Groups;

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
        $notifications = $user->unreadNotifications;
        showNotifications();

        $allowed_refresh_rate = $user->get_allowed_refresh_rate();
        // [$jobs_metrics, $filed_jobs_metrics] = get_users_jobs($user->id, $this->databaseName, "metrics");
        
            
        // получаем расписание 
        $user_shedule = get_user_shedule($user->id);
        $list_shedule = [];
        foreach ($user_shedule as $group) {
            $name_group = $group->name;
            $time_shedules = (json_decode($group->update_shedule));
            
            $list_shedule[$name_group]['allowed_refresh_rate'] = $group->allowed_refresh_rate;
            foreach ($time_shedules as $time) {

                $list_shedule[$name_group]['times'][$time] = $time;
            }
        }
        // dd($list_shedule);
        // получаем поставленные задачи

        return view('tasks', [
            'notifications' => $notifications,
            'list_shedule' => $list_shedule
        ]);
    }


    public function tasks_update (Request $request) {
        $user = Auth::user();
        $user_id = $user->id;
        
        $groups_shed = $request->schedule;

        foreach ($groups_shed as $group_name => $group_shed) {
            $group = Group::where('name', $group_name)->first();
            $group_id = $group?->id;

            $existing_record = Users_Groups::where("user_id", $user_id)->where("group_id", $group_id)->first();
            $existing_record->update_shedule = json_encode($group_shed);
            $existing_record->save();
        }
        return redirect("tasks");
    }
}
