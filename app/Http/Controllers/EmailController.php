<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Notifications\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;


class EmailController extends Controller
{
    private $databaseName;

    public function __construct() {
        $this->databaseName    = env("DB_DATABASE");
    }   

    public function index() {
        $user = Auth::user();

            $notifications = $user->unreadNotifications;
            showNotifications();
            
        return view('auth.verify-email', [            
            'notifications' => $notifications,
        ]);
    }

    public function send_verif_message(Request $request) {
        
        if ($request->email != $request->user()->email) {
            $data = [
                "email" => $request->email,
                "login" => $request->email,
            ];
            write_to_db("$this->databaseName.users", ["id" => $request->user()->id], $data);
            $request->user()->notify(new UserNotification("Ваша почта была изменена!"));
        }
        
        $request->user()->sendEmailVerificationNotification();
        $request->user()->notify(new UserNotification("Ссылка для подтверждения отправлена! 
        Проверьте новые сообщение на указанной почте, 
        если сообщения нет, проверьте папку спама."));

        return back();
    }

    public function verify_user(Request $request) {
        
        if ($request->user()->hasVerifiedEmail()) {
            return redirect('/'); // Если email уже подтверждён
        }

        $request->user()->markEmailAsVerified(); // Подтверждаем email
        $request->user()->notify(new UserNotification("Ваш email успешно подтверждён!"));
        // $request->fulfill();

        return redirect('/');
    }

}
