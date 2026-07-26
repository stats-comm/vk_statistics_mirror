<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Crypt;

use App\Notifications\UserNotification;

class AdminController extends Controller
{
    public function index(){
        $user = Auth::user();
    
        $users = DB::table('users')
            ->whereNot('id', Auth::user()->id)
            ->get();
        
        $notifications = $user->unreadNotifications;
        showNotifications();
    
        return view('app.admin', [
            "users" => $users,
            'notifications' => $notifications,
        ]);
    }

 
    public function is_active (Request $request, $user_id) {
        $user = Auth::user();
        $next_val = !(DB::table('users')
                        ->where('id', $user_id)
                        ->first()->is_active);

        DB::table('users')
            ->where('id', $user_id)
            ->update(['is_active' => $next_val]);

        
        $user->notify(new UserNotification("Активность сменена"));

        $referer = $request->headers->get('referer');
        return redirect()->to($referer); 
    }
    public function get_token () {
        $user = Auth::user();
        return Crypt::decrypt($user->vk_access_token);
    }


}
