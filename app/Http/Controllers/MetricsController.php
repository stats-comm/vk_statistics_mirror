<?php

namespace App\Http\Controllers;

use App\Exceptions\ErrorException;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Encryption\DecryptException;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\Routing\Matcher\RedirectableUrlMatcherInterface;

class MetricsController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user_id = $user->id;
        DB::connection();

        $groups = DB::select("select 
	                            *
                            from laravel.vk_groups_metrics 
                            left join laravel.groups ON (laravel.vk_groups_metrics.group_id = laravel.groups.id) 
                            where user_id = ?;", [$user_id]);

        $message = session('message');
        $valid_groups = [];

        foreach ($groups as $group) {
            if (!in_array(null, (array)$group, true)) {
                $valid_groups[] = $group; // Добавляем только валидные группы
            } else {
                $message = $message . ' Есть некорректные записи. Обновите группы!';
            };
        }  

        return view('groups', [
            'name_page' => 'StartPage',
            'groups'    => $valid_groups,
            'message'   => $message
        ]);
    }

    // добавить новую группу 
    public function store(Request $request)
    {
        $id_record_group = 0;
        $user = auth()->user();
        $user_id = $user->id;
        
        $users_groups = DB::select("
            SELECT *  
            FROM laravel.vk_groups_metrics
            JOIN (
                SELECT 
                    m.group_id,
                    MAX(m.timestamp) As max_timestamp
                FROM laravel.vk_groups_metrics m
                WHERE m.user_id = ? 
                GROUP BY m.group_id
            ) AS latest_group
            ON laravel.vk_groups_metrics.group_id = latest_group.group_id
            AND laravel.vk_groups_metrics.timestamp = latest_group.max_timestamp
            WHERE laravel.vk_groups_metrics.user_id = ?;", [$user_id, $user_id]);

        if ($user->allowed_count_groups != 0 && $user->allowed_count_groups <= count($users_groups)) {
            return redirect('home')
                ->with(['message' => 'Допущен лимит по количеству групп', 'status' => 0]);          
        
        }
        
        // $result_members = $result_posts = "";
        
        try {
            $validation_response = Validator::make($request->all(), [
                // 'name_group' => 'required|string|min:1|max:255|regex:/^[\p{L}\d\s\-]+$/u',
                'url_group' => 'required|url|max:2083',
                'date' => 'required|integer|min:1',

            ], [
                // 'name_group.required'   => "Поле 'Имя группы' обязательно для заполнения.",
                // 'name_group.string'     => "Поле 'Имя группы' должно содержать строку.",
                // 'name_group.min'        => "Поле 'Имя группы' должно содержать как минимум 1 символ.",
                // 'name_group.max'        => "Поле 'Имя группы' не должно превышать 255 символов.",
                // 'name_group.regex'      => "Поле 'Имя группы' может содержать только буквы, цифры, пробелы, дефисы и подчеркивания.",
                'url_group.required'    => "Поле 'URL группы' обязательно для заполнения.",
                'url_group.url'         => "Поле 'URL группы' должно содержать корректный URL.",
                'url_group.max'         => "Поле 'URL группы' не должно превышать 2083 символов.",
                'date.required'         => "Поле 'Дни' обязательно для заполнения.",
                'date.integer'          => "Поле 'Дни' должно быть числом.",
            ]);


            $validation_response->validate();
            $url_group = '1' . $request->url_group;

            if (strpos($url_group, 'https') ==  false) {
                $id_group = $request->url_group;
            } else {
                $id_group = str_replace("1https://vk.com/", "", $url_group);
            }

            // DecryptException ++
            $vk_access_token    = Crypt::decrypt($user->vk_access_token);
            $vk_access_token    = json_decode($vk_access_token, true);
            // DecryptException --

            // Проверим существование переданной группы
            
            $parametrs          = "group_id=$id_group&v=5.199";
            $info_bygroup       = connect_to_vk_api("groups.getById", $parametrs, $vk_access_token);
            $info_bygroup       = json_decode($info_bygroup[0]);
            // dd($info_bygroup);
            if (isset($info_bygroup->response) && isset($info_bygroup->response->groups)) {
                $info_bygroup = $info_bygroup->response->groups[0]; 

                $vk_group_name  = $info_bygroup->name;
                $link           = $request->url_group;
                $vk_group_id    = $info_bygroup->id;
                $screen_name    = $info_bygroup->screen_name;
                $is_closed      = $info_bygroup->is_closed;

                $data = [
                    'name'          => $vk_group_name, 
                    'link'          => $link, 
                    'vk_group_id'   => $vk_group_id, 
                    'screen_name'   => $screen_name, 
                    'is_closed'     => $is_closed
                ];
                
                $id_record_group = write_to_db('laravel.groups', ['vk_group_id', $vk_group_id], $data);

            } else {
                $sub_error = $info_bygroup->error->error_msg;
                if (strpos($sub_error, 'group_id not domain')) {
                    return redirect('home')
                        ->with(['message' => "Группы с ткаим ид не существует!", 'status' => 0])
                        ->withInput(); 
                
                };
            }

            // Получим количество участников и метрики

            $parametrs          = "group_id=$id_group&count=0&v=5.199";
            $response_members   = connect_to_vk_api("groups.getMembers", $parametrs, $vk_access_token);

            $parametrs          = "owner_id=$id_group&count=40&filter='all'&v=5.199";
            $response_posts     = connect_to_vk_api("wall.get", $parametrs, $vk_access_token);
            
            $result_members     = json_decode($response_members[0]);
            $result_posts       = json_decode($response_posts[0]);

            if (isset($result_posts->response) && isset($result_posts->response->items)) {
                $result_posts   = $result_posts->response->items;
            } else {
                throw new ErrorException("Ошибка получения метрик");
            }

            if (isset($result_members->response) && isset($result_members->response->count)) {
                $subscribers   = $result_members->response->count;
            } else {
                $subscribers = 0;
            }

            $likes = $reposts = $views = $comments = $cnt_posts = 0;
            $time_interval_days = ($request->date > 0) ? $request->date : 1; // Количество дней, за которое загребаем статистику 
            foreach ($result_posts as $now_post) {

                $date_post = (new DateTime())->setTimestamp($now_post->date);
                $days_ago = (new DateTime())->diff($date_post)->days;
                // dd($result_posts);
                if ($time_interval_days  < $days_ago) {
                    continue;
                }

                $likes          += $now_post->likes->count;
                $reposts        += $now_post->reposts->count;
                $views          += $now_post->views->count;
                $comments       += $now_post->comments->count;
                $cnt_posts      += 1;
            }

            $data = [
                "likes"         => $likes,
                "reposts"       => $reposts,
                "views"         => $views,
                "cnt_comments"  => $comments,
                "subscribers"   => $subscribers,
                "cnt_posts"     => $cnt_posts,
                "timestamp"     => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours')),
                "time_interval_days" => $time_interval_days,
                "group_id"      => $id_record_group,
                "user_id"       => $user_id
            ];

            write_to_db("laravel.vk_groups_metrics", ["group_id", $id_record_group], $data);

            return redirect('home')
                ->with(['message' => 'данные добавлены', 'status' => true]);

        } catch (ValidationException $error) {

            return redirect('home')
                ->with(['name_page' => 'Регистрация'])
                ->withErrors($error->errors())
                ->withInput();
        } catch (DecryptException $error) {
            // Ошибка декодирования:
            Log::error('user_id: ' . $user_id . '; Ошиббка декодирования: ' . $error->getMessage());
            return redirect('home')
                ->with(['message' => 'ошибка связанная с шифрованием токеном! Обратитесь в поддержку!']);
        } catch (ErrorException $error) {

            Log::error('user_id: ' . $user_id . '; ' . $error->getMessage() . '; url_group: ' . $request->url_group); // Логируем ошибку
            return redirect('home')
                ->with(['name_page' => 'Регистрация', 'message' => "Ошибка при записи группы", 'status' => 0])
                ->withInput();
        }
    }

    
    // обновить все группы
    public function update()
    {

        $user = auth()->user();
        
        $user_id = $user->id;
        
        // $groups = DB::select("select * from laravel.groups where user_id = ?;", [$user_id]);
        
        $users_groups = DB::select("
        SELECT *  
        FROM laravel.vk_groups_metrics
        JOIN (
            SELECT 
                m.group_id,
                MAX(m.timestamp) As max_timestamp
            FROM laravel.vk_groups_metrics m
            WHERE m.user_id = ? 
            GROUP BY m.group_id
        ) AS latest_group
        ON laravel.vk_groups_metrics.group_id = latest_group.group_id
        AND laravel.vk_groups_metrics.timestamp = latest_group.max_timestamp
        WHERE laravel.vk_groups_metrics.user_id = ?;", [$user_id, $user_id]);
        
        $txt_error = "";
        $status    = 1;

        if (count($users_groups) == 0) {
            return redirect('home')->with(['message' => 'у вас нет добавленных групп', 'status' => true]);
        }

        try {

            foreach ($users_groups as $group) {

                $time_interval_days = $group -> time_interval_days;

                // DecryptException ++ 
                $vk_access_token    = DB::table('laravel.users')
                    ->where('id', $user_id)->first()->vk_access_token;

                $vk_access_token    = Crypt::decrypt($vk_access_token);
                $vk_access_token    = json_decode($vk_access_token, true);
                // DecryptException --

                $parametrs = "group_id=$group->group_id&count=0&v=5.199";
                $response_members   = connect_to_vk_api("groups.getMembers", $parametrs, $vk_access_token);

                $parametrs = "owner_id=$group->group_id&count=40&filter=all&v=5.199";
                $response_posts     = connect_to_vk_api("wall.get", $parametrs, $vk_access_token);

                $result_members     = json_decode($response_members[0]);
                $result_posts       = json_decode($response_posts[0]);

                if (isset($result_posts->response) && isset($result_posts->response->items)) {
                    $result_posts   = $result_posts->response->items;
                } else {

                    $info_now_group = DB::table('laravel.groups')
                                            -> where('id', $group->group_id)
                                            ->first();
                    // dd($info_now_group->name);

                    $status = 0;
                    $txt_error = $txt_error . " Ошибка подключения к группе: " . $info_now_group->name . " группа не обновлена;";

                    Log::error('user_id: ' . $user_id . ' ' . $txt_error . " Ошибка подключения к группе: " . $info_now_group->name . " код ошибки: " . $result_posts->error->error_code . " текст ошибки: " .$result_posts->error->error_msg ); // Логируем ошибку
                    continue;
                }
                if (isset($result_members->response) && isset($result_members->response->count)) {
                    $subscribers   = $result_members->response->count;
                } else {
                    $subscribers = 0;
                }

                $likes = $reposts = $views = $comments = $cnt_posts = 0;

                foreach ($result_posts as $index => $now_post) {
                    
                    $date_post = (new DateTime())->setTimestamp($now_post->date);  
                    $days_ago = (new DateTime())->diff($date_post)->days;
                                        
                    if ($time_interval_days < $days_ago) {
                        if ($index > 0) {
                            break;
                        }
                        continue;
                    }
                    // Добавить ограничение по дате 
                    $likes          += $now_post->likes->count;
                    $reposts        += $now_post->reposts->count;
                    $views          += $now_post->views->count;
                    $comments       += $now_post->comments->count;
                    $cnt_posts      += 1;
                }

                $data = [
                    "likes"         => $likes,
                    "reposts"       => $reposts,
                    "views"         => $views,
                    "cnt_comments"  => $comments,
                    "subscribers"   => $subscribers,
                    "cnt_posts"     => $cnt_posts,
                    "timestamp"     => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours')),
                    "time_interval_days" => $time_interval_days,
                    "group_id"      => $group->group_id,
                    "user_id"       => $user_id];

                $result_writing_posts = write_to_db("laravel.vk_groups_metrics", ["group_id", $group->group_id], $data);
            }
            return redirect('home')
                ->with(['message' => $txt_error, 'status' => $status]);

        } catch (DecryptException $error) {
            // Ошибка декодирования:
            Log::error('user_id: ' . $user_id . '; Ошиббка декодирования: ' . $error->getMessage());
            return redirect('home')
                ->with(['message' => 'Ошибка свсязанная с шифрованием токеном! Обратитесь в поддержку']);
        } catch (ErrorException $error) {

            Log::error('user_id: ' . $user_id . '; Неизвестная ошибка: ' . $error->getMessage()); // Логируем ошибку

            return redirect('home')
                ->with(['message' => 'Неизвестная ошибка. Обратитесь в поддержку.', 'status' => 0])
                ->withInput();
        }
    }

    // удалить группу
    public function delete($id_group)
    {
        DB::table('laravel.vk_groups_metrics')->where('group_id', $id_group)->delete();

        return redirect('home')
            ->with(['message' => 'Метрики удалены', 'status' => 1]);
    }
}
