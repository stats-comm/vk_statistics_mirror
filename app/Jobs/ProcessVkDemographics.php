<?php

namespace App\Jobs;

use App\Models\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use DateTime;

use App\Exceptions\ErrorException;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;

use App\Notifications\UserNotification;
use SebastianBergmann\Type\VoidType;

class ProcessVkDemographics implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public    int $user_id;
    
    protected $screen_name;
    protected $id_group;
    protected $databaseName; 

    private $vk_access_token;


    public function __construct($screen_name, $vk_access_token, $id_group, $user_id)
    {        
        $this->screen_name      = $screen_name;
        $this->vk_access_token  = $vk_access_token;
        $this->id_group         = $id_group;
        $this->user_id          = $user_id;

        $this->databaseName    = env("DB_DATABASE");
    }

    public function get_id_group()
    {
        return $this->id_group;
    }


    public function handle(): void
    {   
        sleep(0.4);
        
        try {
            $groups_data = DB::table("{$this->databaseName}.groups") -> where('id', $this->id_group)->first();
            $our_id_group = $groups_data->id;
            $user = User::find($this->user_id);
            $start_from = "first_start";
            
            do {
                $parametrs = "group_id=$this->screen_name&start_from=$start_from&v=5.199&fields=bdate,sex,city";
            
                $id_users_this_group = connect_to_vk_api("groups.getMembers", $parametrs, $this->vk_access_token);
                $result_id_users_this_group = json_decode($id_users_this_group[0]);
        
                $date_cities = [];

                if (isset($result_id_users_this_group->response) && isset($result_id_users_this_group->response->items)) {
                    $id_users_this_group = $result_id_users_this_group->response->items;

                    $cities_to_check = [];
                    $cities_to_insert = [];
                    // Займемся городами
                    foreach ($id_users_this_group as $user) {
                        if (isset($user->city)) {
                            $city = $user->city;
                            $id_city = $city->id;
                            $title_city = $city->title;

                            $cities_to_check[$id_city] = [
                                'city_id' => $id_city,
                                'title' => $title_city
                            ];
                        }
                    }

                    $existing_cities = DB::table("{$this->databaseName}.cities")
                        ->whereIn("city_id", array_keys($cities_to_check)) 
                        ->get()
                        ->keyBy("city_id");

                    // Отделяем существующие города от тех, которых нет
                    foreach ($cities_to_check as $id => $cityData) {
                        if (!isset($existing_cities[$id])) {
                            $cities_to_insert[] = $cityData;
                        }
                    }

                    if (!empty($cities_to_insert)) {
                        DB::table("{$this->databaseName}.cities")->insert($cities_to_insert);
                        
                        $existing_cities = DB::table("{$this->databaseName}.cities")
                            ->whereIn("city_id", array_keys($cities_to_check)) 
                            ->get()
                            ->keyBy("city_id");
                    }


                    $cityMap = $existing_cities->mapWithKeys(function ($item) {
                        return [$item->city_id => $item->id];
                    });

                    // Обрабатываем пользователей
                    $users_to_check = [];
                    $users_to_insert = [];
                    
                    foreach ($id_users_this_group as $user) {
                        // отбираем поля
                        $vk_id = $user->id;
                        $name = "$user->first_name $user->last_name";
                        $sex = isset($user->sex) ? ($user->sex == 1 ? "female" : "male") : null;
                        $bdate = isset($user->bdate) ? ($user->bdate) : null;
                        $our_id_city = isset($user->city) ? $cityMap[$user->city->id] : null;

                        $data_user = [
                            "vk_id"     => $vk_id,
                            "name"      => $name,
                            "sex"       => $sex,
                            "bdate"     => $bdate,
                            "city_id"   => $our_id_city
                        ];

                        $users_to_check [$vk_id] = $data_user;
                        
                        $dependency = [
                            "group_id" => $our_id_group,
                            "user_vk_id" => null 
                        ];
                    }


                    $existing_users = DB::table("{$this->databaseName}.users_vk")
                        ->whereIn("vk_id", array_keys($users_to_check)) 
                        ->get()
                        ->keyBy("vk_id");

                    
                    // Отделяем существующих юзеров от несущесвутющих
                    foreach ($users_to_check as $id => $data) {
                        if (!isset($existing_users[$id])) {
                            $users_to_insert[] = $data;
                        }
                    }

                    if (!empty($users_to_insert)) {
                        DB::table("{$this->databaseName}.users_vk")->insert($users_to_insert);  
                    }

                    $existing_users = DB::table("{$this->databaseName}.users_vk")
                            ->whereIn("vk_id", array_keys($users_to_check)) 
                            ->get()
                            ->keyBy("id")
                            ->toArray();

                    // Собираем зависимости
                    $deepences_to_insert = [];
                    $existing_deepences = DB::table("{$this->databaseName}.members_groups")
                        ->whereIn("user_vk_id", array_keys($existing_users)) 
                        ->where("group_id", $our_id_group) 
                        ->get()
                        ->keyBy("user_vk_id");


                    foreach ($existing_users as $id => $data) {
                        if (!isset($existing_deepences[$id])) {
                            $deepences_to_insert [] = [
                                "group_id" =>  $our_id_group, 
                                "user_vk_id" => $id
                            ];
                        }

                    }

                    if (!empty($deepences_to_insert)) {
                        DB::table("{$this->databaseName}.members_groups")->insert($deepences_to_insert);   
                    }

                    $start_from = $result_id_users_this_group->response->next_from; 
                }
                else {
                    
                }

            } while (!$start_from == "");

        } catch (\Throwable $th) {
            


        }
    
    }

}