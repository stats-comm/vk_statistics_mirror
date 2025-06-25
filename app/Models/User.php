<?php

namespace App\Models;

use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\DB;

 
class User extends Authenticatable implements MustVerifyEmail, CanResetPassword 
{
    use HasApiTokens, HasFactory, Notifiable, \Illuminate\Auth\Passwords\CanResetPassword;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string, string>
     */
    protected $fillable = [
        'name',
        'login',
        'email',
        'password',
        'role_id',
        // 'vk_access_token',
        // 'bdate', 
        // 'vk_user_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function get_allowed_number_days()
    {
        $role = DB::table("users_roles")
            ->where("id", $this->role_id)
            ->first();
        $allowed_cnt_days = $role->allowed_number_days;    
        return $allowed_cnt_days;
    }

    public function get_allowed_number_groups(){
        $role = DB::table("users_roles")
            ->where("id", $this->role_id)
            ->first();
        $allowed_cnt_groups = $role->allowed_number_groups;    
        return $allowed_cnt_groups;
    }

    public function get_allowed_refresh_rate() {
        $role = DB::table("users_roles")
            ->where("id", $this->role_id)
            ->first();
        $allowed_refresh_rate = $role->allowed_refresh_rate;    
        return $allowed_refresh_rate;
    }

    public function get_id()
    {
        return $this->id;
    }
    
    public function getRouteKeyName()
    {
        return 'id';
    }
    
    public function getBroadcastChannelName()
    {
        return 'App.Models.User.' . $this->id;
    }
}
