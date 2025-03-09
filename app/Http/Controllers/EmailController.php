<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Notifications\UserNotification;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function index() {
        $user = Auth::user();

            $notifications = $user->unreadNotifications;
            showNotifications();
            
        return view('auth.verify-email', [            
            'notifications' => $notifications,
        ]);
    }

    public function send_verif_message(Request $request) {

        $request->user()->sendEmailVerificationNotification();
        $request->user()->notify(new UserNotification("Ссылка для подтверждения отправлена! 
        Проверьте новые сообщение на указанной почте, 
        если сообщение не найдете, проверьте папку спама."));

        return back();
    }

    public function verify_user(Request $request) {
        
        $request->fulfill();
        return redirect('/home');
    }

}
