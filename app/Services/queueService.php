<?php

// app/Services/QueueService.php
namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class QueueService
{
    private $databaseName; 

    public function __construct()
    {
        $this->databaseName = env('DB_DATABASE');
    }

    public function get_deamons () 
    {

    }

    
    public function get_jobs () 
    {
        
    }

}