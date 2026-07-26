<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class GroupsRepository
{
    public function getUsersGroups(int $userId)
    {
        return DB::select("
            SELECT  
                g.id,
                g.name,
                g.link,
                SUM(mm.likes) as likes,
                SUM(mm.views) as views, 
                SUM(mm.comments) as comments, 
                MAX(mm.subscribers) as subscribers,
                MAX(mm.subscribers) - MIN(mm.subscribers) as subscribersGrowth, 
                SUM(mm.posts) as posts, 
                MAX(mm.updated_at) as updated_at

            FROM users_groups ug
                LEFT JOIN `groups` g 
                    ON ug.group_id = g.id 
                LEFT JOIN `monthly_metrics` mm 
                    ON ug.group_id = mm.group_id
            WHERE ug.user_id = ?
                AND mm.month >= DATE_FORMAT(CURDATE(), '%Y-%m-01')     -- первый день текущего месяца
                AND mm.month <= LAST_DAY(CURDATE())                   -- последний день текущего месяца
            GROUP BY
                g.id,
                g.name,
                g.link
            ", [$userId]);

        // return DB::select("
        //     SELECT
        //         ug.group_id,
        //         ug.user_id,
        //         ug.last_update,
        //         DATE_SUB(CURDATE(), INTERVAL ug.given_number_days DAY) as date_start,
        //         CURDATE() as date_end,
        //         g.name,
        //         g.link,
        //         MAX(vgm.timestamp) as timestamp,
        //         MAX(vgm.subscribers) as subscribers,
        //         SUM(vgm.likes) as likes,
        //         SUM(vgm.reposts) as reposts,
        //         SUM(vgm.views) as views,
        //         SUM(vgm.cnt_comments) as cnt_comments,
        //         SUM(vgm.cnt_posts) as cnt_posts
        //     FROM `users` u
        //         LEFT JOIN users_roles ur ON ur.id = u.role_id
        //         LEFT JOIN users_groups ug ON ug.`user_id` = u.id
        //         LEFT JOIN `vk_groups_metrics` vgm ON vgm.group_id = ug.group_id
        //             AND vgm.date_day_metrics >= ug.date_start
        //             AND vgm.date_day_metrics <= ug.date_end
        //         LEFT JOIN `groups` g ON g.id = ug.group_id
        //     WHERE u.id = ? AND NOT ug.group_id IS NULL
        //     GROUP BY
        //         ug.group_id,
        //         g.name,
        //         g.link,
        //         ug.user_id,
        //         ug.last_update,
        //         ug.date_start,
        //         ug.date_end,
        //         ug.given_number_days", [$userId]);
    }
}
