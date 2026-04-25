<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\UserNotification;

class JobController extends Controller
{
    private $databaseName; 

    public function __construct()
    {
        DB::connection();
        $this->databaseName = env('DB_DATABASE');
    }


    public function index () {
        $user = Auth::user();

        [$jobs_metrics, $filed_jobs_metrics] = get_users_jobs($user->id, $this->databaseName, "metrics");
        // [$jobs_demographics, $filed_jobs_demographics] = get_users_jobs($user->id, $this->databaseName, "demographics");
        
        show_defects();
        $notifications = $user->unreadNotifications;
        showNotifications();
        
        return view('app.jobs', [
            'notifications' => $notifications,
            'jobs'          => $jobs_metrics,
            'filed_jobs'    => $filed_jobs_metrics,

            // 'jobs_demographics'          => $jobs_demographics,
            // 'filed_jobs_demographics'    => $filed_jobs_demographics
        ]);
    }

    public function delete ($id_job) {
        $user = Auth::user();
        DB::table("jobs")
            ->where("id", $id_job)
            ->delete();

        $user->notify(new UserNotification("Задача удалена."));

        
        return redirect("jobs");
    }

}
