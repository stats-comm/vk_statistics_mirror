<?php


namespace App\Http\Controllers\API;


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Notifications\UserNotification;

use App\Models\User;


class APIUsersController extends BaseController
{
    public function profile(Request $request)
    {   
        $user = auth('sanctum')->user();
        if (!$user) {
            return $this->sendError('Unauthenticated', 'пользователь не аутентифицирован.', 401);
        }
        $result = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'gender' => $user->gender,
                'timezone' => $user->timezone,
            ];
        return $this->sendResponse($result, 'успех');
    }
}
