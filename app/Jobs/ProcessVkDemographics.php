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
                
                if (isset($result_id_users_this_group->response) && isset($result_id_users_this_group->response->items)) {
                    $id_users_this_group = $result_id_users_this_group->response->items;

                    foreach ($id_users_this_group as $user) {
                        // отбираем поля
                        $vk_id = $user->id;
                        $name = "$user->first_name $user->last_name";
                        $sex = null;
                        $bdate = null;
                        $our_id_city = null;
                        // могут быть скрыты

                        if (isset($user->sex)) {
                            $sex = ($user->sex == 0) ? null : $user->sex;
                            if (!$sex == null) {
                                $sex = ($user->sex == 1) ? "female" : "male";
                            }
                        }
                        if (isset($user->bdate)) {
                            $bdate = $user->bdate;
                        }
                        
                        if (isset($user->city)) {
                            $city = $user->city;
                            $id_city = $city->id;
                            $title_city = $city->title;

                            $data_city = [
                                'city_id' => $id_city , 
                                'title'   => $title_city
                            ];

                            $our_id_city = write_to_db("{$this->databaseName}.cities", ['city_id' => $id_city], $data_city);

                        }
                        
                        // соберем данные пользователя для записи 
                        $data_user = [
                            "vk_id"     => $vk_id,
                            "name"      => $name,
                            "sex"       => $sex,
                            "bdate"     => $bdate,
                            "city_id"   => $our_id_city
                        ];
                        // dd($data_user);

                        // проверяем есть ли юзер в нашей системе 
                        // нету? Записываем
                        // есть? все гуд
                        $our_id_vk_user = write_to_db("{$this->databaseName}.users_vk", ['vk_id' => $vk_id], $data_user);
                        
                        $condition = [
                            "group_id" => $our_id_group,
                            "user_vk_id" => $our_id_vk_user
                        ];

                        $res_savisimosty = write_to_db("{$this->databaseName}.members_groups", $condition, $condition);

                        // $res_savisimosty = write_user_groups_dependence($this->databaseName, $our_id_group, $our_id_vk_user, $condition);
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