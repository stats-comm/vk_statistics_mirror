<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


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

        // [$jobs_metrics, $filed_jobs_metrics] = get_users_jobs($user->id, $this->databaseName, "metrics");

        // получаем расписание 
        $users_groups = DB::table("users_groups")->where("user_id", $user->id)->get();
        dd($users_groups);
        // получаем поставленные задачи

        return view('tasks', [
            'notifications' => $notifications,

        ]);
    }
}
