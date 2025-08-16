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

    public function get_users_groups() {
        $users_groups = DB::select("SELECT * FROM `users_groups` LEFT JOIN `groups` ON `users_groups`.`group_id` = `groups`.id WHERE `user_id` = ?", [$this->id]);
        return $users_groups;
    }

    public function get_metrics_users_groups() {
        $users_groups = DB::select("
            SELECT 
                users_groups.group_id as group_id,
                users_groups.user_id as user_id,
                DATE_SUB(CURDATE(), INTERVAL `users_groups`.`given_number_days` DAY) as date_start,
                CURDATE() as date_end,
                groups.name as name, 
                MAX(vk_groups_metrics.timestamp) as timestamp,
                MAX(vk_groups_metrics.subscribers) as subscribers,
                SUM(vk_groups_metrics.likes) as likes,
                SUM(vk_groups_metrics.reposts) as reposts,
                SUM(vk_groups_metrics.views) as views,
                SUM(vk_groups_metrics.cnt_comments) as cnt_comments,
                SUM(vk_groups_metrics.cnt_posts) as cnt_posts
  
            FROM `users` as `user`
                LEFT JOIN `users_roles` ON `users_roles`.id = `user`.`role_id` 
            	LEFT JOIN `users_groups` ON `users_groups`.`user_id` = `user`.id
                LEFT JOIN `vk_groups_metrics` ON `vk_groups_metrics`.group_id = `users_groups`.group_id
                    AND vk_groups_metrics.date_day_metrics >= users_groups.date_start
                    AND vk_groups_metrics.date_day_metrics <= users_groups.date_end
                LEFT JOIN `VK_subscribers_metrics` ON `VK_subscribers_metrics`.group_id = `users_groups`.group_id
                LEFT JOIN `groups` ON `groups`.id = `users_groups`.group_id    
                
                WHERE `user`.id = ?
                    
            GROUP BY 
                `users_groups`.group_id,
                `groups`.name,
                `users_groups`.user_id,
                `users_groups`.date_start,
                `users_groups`.date_end,
                `users_groups`.`given_number_days`", [$this->id]);
        return $users_groups;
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
