<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobController extends Controller
{
    private $databaseName; 
    private $jobs;

    public function __construct()
    {
        $this->databaseName = env('DB_DATABASE');
        $this->jobs = "";

    }


    public function index () {
        
        // dd("Просмотр джобов");
        return view('jobs', [
            'jobs'        => $this->jobs
        ]);
    }

}
