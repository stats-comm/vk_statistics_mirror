<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\ViewModels\AnalyticsViewModel;

use App\Models\User;

class AnalyticsController extends Controller
{
    public function index () {

        $ViewModel =  new AnalyticsViewModel(auth()->user());

        return view('app.analytics', $ViewModel->toArray());

    }
}
