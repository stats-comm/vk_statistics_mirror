<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class SheduleRepository
{
    
    public function getUserShedules(int $userId) {
        return DB::select("
            SELECT 
                `groups`.name,
                `groups`.link,
                `users_groups`.`update_shedule`
            FROM `users_groups` 
                LEFT JOIN `groups` ON `users_groups`.group_id = `groups`.id
            WHERE `users_groups`.user_id = ?
                
            GROUP BY 
                `groups`.name,
                `groups`.link,
                `users_groups`.`update_shedule`
            ", [$userId]); 
    }

}