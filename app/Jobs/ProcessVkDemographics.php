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
use Illuminate\Support\Facades\Auth;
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
        $now = new DateTime();
        $now->setTime(0,0,0);
        $now_ts = $now->getTimestamp();  
        $now_datetime = $now->format('Y-m-d H:i:s');
      
        $user = User::find($this->user_id);

        $was_collection = DB::table("$this->databaseName.VK_subscribers_metrics")
                            ->where("group_id", $this->id_group)
                            ->where("created_at", ">", $now_ts)
                            ->get();

        if ($was_collection->count() != 0) {
            $user->notify(new UserNotification("Данные демографии сегодня уже были собраны"));
            return;
        }             

        try {
            $groups_data = DB::table("{$this->databaseName}.groups") -> where('id', $this->id_group)->first();
            $our_id_group = $groups_data->id;
            $user = User::find($this->user_id);
            $start_from = "first_start";

            $male = 0;
            $female = 0;
            $inspecified_floor = 0;
            
            $data_cities = [];
            $data_age = [
                "14-16"     => 0,
                "17-18"     => 0,
                "19-21"     => 0,
                "22-29"     => 0,
                "30-39"     => 0,
                "40-50"     => 0,
                "50+"       => 0,
                "undefined" => 0,
            ];
            do {
                $parametrs = "group_id=$this->screen_name&start_from=$start_from&v=5.199&fields=bdate,sex,city";
            
                $id_users_this_group = connect_to_vk_api("groups.getMembers", $parametrs, $this->vk_access_token);
                $result_id_users_this_group = json_decode($id_users_this_group[0]);
                if (isset($result_id_users_this_group->error) && ($result_id_users_this_group->error->error_code == 9 || $result_id_users_this_group->error->error_code == 6)) {
                    $this->fail(new \Exception("Ошибка при сборе данных демографии! код: " . $result_id_users_this_group->error->error_code ));
                }
                
                $list_users = $result_id_users_this_group->response->items;
                foreach ($list_users as $vk_user) {
                    
                    isset($vk_user->sex) ? ($vk_user->sex == 1 ? $female ++ : $male ++) : $inspecified_floor ++;
                    isset($vk_user->city) ? ( isset($data_cities[$vk_user->city->title]) ? $data_cities[$vk_user->city->title] ++ : $data_cities[$vk_user->city->title] = 1 ) : null;
                    
                    $bdate = isset($vk_user->bdate) ? convertToDate($vk_user->bdate) : null;
                    if ($bdate) {
                        $age = $bdate->diff($now)->y;
                        
                        if ($age >= 14 && $age <= 16) {
                            $data_age["14-16"]++;
                        } elseif ($age >= 17 && $age <= 18) {
                            $data_age["17-18"]++;
                        } elseif ($age >= 19 && $age <= 21) {
                            $data_age["19-21"]++;
                        } elseif ($age >= 22 && $age <= 29) {
                            $data_age["22-29"]++;
                        } elseif ($age >= 30 && $age <= 39) {
                            $data_age["30-39"]++;
                        } elseif ($age >= 40 && $age <= 50) {
                            $data_age["40-50"]++;
                        } elseif ($age >= 51) {
                            $data_age["50+"]++;
                        }

                    } else {
                        $data_age["undefined"] ++;
                    }  
                }

                $start_from = $result_id_users_this_group->response->next_from;
                sleep(rand(3, 15));
            } while (!$start_from == "");
            
            $cnt_subscribers = $inspecified_floor + $female + $male;
            
            $percent_womens      =  $female / $cnt_subscribers * 100;
            $percent_mens        =  $male / $cnt_subscribers * 100;
            $percent_inspecified =  100 - $percent_mens - $percent_womens;
            
            $data_to_write = [
                "group_id" => $this->id_group,
                "percent_womens" => $percent_womens,
                "percent_mens" => $percent_mens,
                "percent_inspecified" => $percent_inspecified,
                "demography" => json_encode($data_cities),
                "age_distribution" => json_encode($data_age),
                "created_at" => $now_datetime
            ];

            DB::table("$this->databaseName.VK_subscribers_metrics")
                ->insert($data_to_write);
            $user->notify(new UserNotification("Данные демографии собраны!"));

        } catch (\Throwable $th) {
            $message="Возникла ошибка при сборе данных демографии!";
            
            if (isset($result_id_users_this_group->error)) {
                $er_code = $result_id_users_this_group->error->error_code;
                $message = $message . "; код er_code;";
            }
            $user->notify(new UserNotification($message));
        } catch (\Exception $e) {
            
            $user->notify(new UserNotification($e->getMessage()));

            $this->fail($e); // Принудительно завершаем выполнение задания с ошибкой
        }
    
    }

}