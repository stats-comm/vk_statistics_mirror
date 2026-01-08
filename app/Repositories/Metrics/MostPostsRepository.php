<?php 

namespace App\Repositories\Metrics;

use App\Services\Metrics\MetricsContext;
use App\Models\MostPosts;
use DateTime;

class MostPostsRepository
{
    public function save(MetricsContext $ctx, array $metrics): void
    {
        foreach ($metrics as $date => $data_metrics) {
            $now_date = new DateTime($date);
            $formattedDate = $now_date->format('Y-m-d');
            
            foreach ($data_metrics as $name_metric => $post) {    
                $post['name_metric'] = $name_metric;

                MostPosts::updateOrCreate([
                        'vk_post'     => $post['vk_post'],
                        'hash'        => $post['hash'],
                        'name_metric' => $name_metric,
                    ],
                $post);
            }
        }
    }
}