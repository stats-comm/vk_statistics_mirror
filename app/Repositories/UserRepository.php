<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function getAllUserInfo(int $user_id)
    {
        return User::query()
            ->where('users.id', $user_id)
            ->leftJoin('users_roles', 'users.role_id', '=', 'users_roles.id')
            ->select([
                'users.email as user_email',
                'users.name as user_name',
                'users.bdate as user_bdate',
                'users.vk_user_id as user_vk_user_id',
                'users.timezone as user_timezone',
                'users.exparation_date as user_exparation_date',
                'users.activation_date as user_activation_date',
                'users_roles.name as role_name',
                'users_roles.allowed_number_groups as role_allowed_number_groups',
                'users_roles.allowed_number_days as role_allowed_number_days',
                'users_roles.allowed_refresh_rate as role_allowed_refresh_rate',
        ])->first();
    }
}
