<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserRepository
{

    public function getAllUserInfo (int $user_id) {
        return User::query()
        ->where('id', $user_id)
        ->leftJoin('users_roles', 'users.role_id', '=', 'users_roles.id')
        ->get();
    }
}