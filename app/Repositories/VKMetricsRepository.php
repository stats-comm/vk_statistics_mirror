<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class VKMetricsRepository
{
    public function getMetrics(int $userId): array
    {
        // 24-11-2025
        return DB::select("
            SELECT 
                g.name,
                dhm.metric_date as date_day_metrics, 
                MAX(dhm.`likes`) likes,
                MAX(dhm.`reposts`) reposts,
                MAX(dhm.`views`) views,
                MAX(dhm.`comments`) cnt_comments,
                MAX(dhm.`subscribers`) subscribers,
                MIN(dhm.`subscribers`) min_subs,
                MAX(dhm.`posts`) posts
            FROM 
                `users_groups` ug
                LEFT JOIN   `detailed_hourly_metrics` dhm 
                    ON ug.group_id = dhm.group_id
                LEFT JOIN `groups` g 
                    ON ug.group_id = g.id

            WHERE ug.user_id = ? 

            GROUP BY 
                g.name, 
                date_day_metrics
            ORDER BY 
             dhm.metric_date", [$userId]);

        // return DB::select("
        //     SELECT 
        //         g.name,
        //         vgm.date_day_metrics,
        //         vgm.subscribers,
        //         vgm.likes,
        //         vgm.reposts,
        //         vgm.views,
        //         vgm.cnt_comments,
        //         vgm.cnt_posts,
        //         vgm.audience_engagement,
        //         vgm.audience_response
        //     FROM users AS u
        //         LEFT JOIN users_roles AS ur ON ur.id = u.role_id
        //         LEFT JOIN users_groups AS ug ON ug.user_id = u.id
        //         LEFT JOIN vk_groups_metrics AS vgm ON vgm.group_id = ug.group_id
        //         LEFT JOIN `groups` AS g ON g.id = ug.group_id
        //     WHERE 
        //         u.id = ?
        //         AND vgm.date_day_metrics IS NOT NULL
        //         AND DATE_SUB(CURDATE(), INTERVAL ur.allowed_number_days DAY) <= vgm.date_day_metrics
        //     ", [$userId]);
    }
    
    
    // 24-11-2025
    public function getHourlyMetrics (int $userId) {
        return DB::select("
            SELECT 
                g.id,
                g.name, 

                dtm.metric_date,
                dtm.metric_hour,
                dtm.subscribers,
                dtm.posts,
                
                dtm.likes,
                dtm.views,
                dtm.comments,
                dtm.reposts,                
            
                dtm.response,
                dtm.engagement
                
            FROM users_groups ug
                LEFT JOIN `groups` g 
                    ON ug.group_id = g.id 
                LEFT JOIN `detailed_hourly_metrics` dtm 
                    ON ug.group_id = dtm.group_id 
                    
            WHERE ug.user_id = ?
            ORDER BY 
                g.id,
                dtm.metric_date,
                dtm.metric_hour
            ", [$userId]);
    }

    public function getMostPostsMetrics (int $userId) {

        return DB::select("
            select 
                ur.allowed_number_days,
                DATE_SUB(CURDATE(), INTERVAL ur.allowed_number_days DAY) as allowed_date_start,
                mpp.date_post as date_day_metrics,
                g.name,
                mpp.vk_post,
                mpp.hash,
                mpp.name_metric
            FROM `users` as u                
                LEFT JOIN users_roles ur ON ur.id = u.role_id
                LEFT JOIN users_groups ug ON ug.user_id = u.id
                LEFT JOIN most_popular_posts mpp ON mpp.group_id = ug.group_id
                LEFT JOIN `groups` g ON g.id = ug.group_id   
            WHERE u.id = ?
                and DATE_SUB(CURDATE(), INTERVAL ur.allowed_number_days DAY) <= mpp.date_post
            ", [$userId]);
    }

    // сумма метрик по часам 
    public function getMostPostsMetrics_HourContext (int $userId) {
        return DB::select("
            SELECT 
                g.name,
                vpm.group_id,
                DATE_FORMAT(MIN(vpm.datetime_recording), '%Y-%m-%d %H:00:00') AS hour_start,
                DATE_FORMAT(DATE_ADD(MIN(vpm.datetime_recording), INTERVAL 1 HOUR), '%Y-%m-%d %H:00:00') AS hour_end,
                COUNT(*) AS posts_count,                            
                SUM(vpm.likes) AS total_likes,
                SUM(vpm.views) AS total_views,
                SUM(vpm.comments) AS total_comments,
                SUM(vpm.reposts) AS total_reposts,
                SUM(vpm.audience_engagement)/COUNT(vpm.audience_engagement) as total_audience_engagement,
				SUM(vpm.audience_response)/COUNT(vpm.audience_response) as total_audience_response

            FROM users_groups ug 
                LEFT JOIN vk_posts_metrics vpm 
                    ON ug.group_id = vpm.group_id
                LEFT JOIN `groups` g 
                    ON vpm.group_id = g.id
            WHERE ug.user_id = ?
            GROUP BY g.name, vpm.group_id, DATE_FORMAT(vpm.datetime_recording, '%Y-%m-%d %H')
            ORDER BY hour_start
        ", [$userId]);
    }

    public function getSubscribersMetrics (int $userId) {
        return DB::select("
            SELECT 
                    ug.group_id,
                    sm.percent_womens,
                    sm.percent_mens,
                    sm.percent_inspecified,
                    sm.demography,
                    sm.age_distribution,
                    g.screen_name,
                    g.name

                FROM users_groups ug
                    LEFT JOIN `VK_subscribers_metrics` sm ON sm.group_id = ug.group_id
                    LEFT JOIN `groups` g ON g.id = ug.group_id
                WHERE 
                    user_id = ?
            ", [$userId]);
    }
}
