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


class GroupController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user_id = $user->id;
        DB::connection();

        $groups = DB::select("select 
	                            *
                            from laravel.groups 
                            left join laravel.posts ON (laravel.groups.id = laravel.posts.group_id) 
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
        $message = ['gradation' => 0, 'text' => '', 'status' => false];

        $user = auth()->user();
        $user_id = $user->id;
        
        $cnt_groups = DB::table('groups')
                ->where('user_id', $user->id)->get();

        if ($user->allowed_count_groups != 0 && $user->allowed_count_groups <= count($cnt_groups)) {
            $message['text'] = 'Допущен лимит по количеству групп';

            return redirect('home')
                ->with(['message' => $message['text'], 'status' => $message['status']]);          
        
        }
        
        $result_members     = "";
        $result_posts       = "";
        $txt_error          = "";
        
        try {
            $validation_response = Validator::make($request->all(), [
                'name_group' => 'required|string|min:1|max:255|regex:/^[\p{L}\d\s\-]+$/u',
                'url_brand' => 'required|url|max:2083',
                'date' => 'required|integer|min:1',

            ], [
                'name_group.required'   => "Поле 'Имя группы' обязательно для заполнения.",
                'name_group.string'     => "Поле 'Имя группы' должно содержать строку.",
                'name_group.min'        => "Поле 'Имя группы' должно содержать как минимум 1 символ.",
                'name_group.max'        => "Поле 'Имя группы' не должно превышать 255 символов.",
                'name_group.regex'      => "Поле 'Имя группы' может содержать только буквы, цифры, пробелы, дефисы и подчеркивания.",
                'url_brand.required'    => "Поле 'URL бренда' обязательно для заполнения.",
                'url_brand.url'         => "Поле 'URL бренда' должно содержать корректный URL.",
                'url_brand.max'         => "Поле 'URL бренда' не должно превышать 2083 символов.",
                'date.required'         => "Поле 'Дни' обязательно для заполнения.",
                'date.integer'          => "Поле 'Дни' должно быть числом.",
            ]);


            $validation_response->validate();
            $url_brand = '1' . $request->url_brand;

            if (strpos($url_brand, 'https') ==  false) {
                $id_group = $request->url_brand;
            } else {
                $id_group = str_replace("1https://vk.com/", "", $url_brand);
            }

            $name               = $request->name_group;
            // DecryptException ++
            $vk_access_token    = Crypt::decrypt($user->vk_access_token);
            $vk_access_token    = json_decode($vk_access_token, true);
            // DecryptException --
            $parametrs          = "group_id=$id_group&count=0&v=5.131";
            $response_members   = connect_to_vk_api("groups.getMembers", $parametrs, $vk_access_token);

            $parametrs          = "owner_id=$id_group&count=40&filter='all'&v=5.131";
            $response_posts     = connect_to_vk_api("wall.get", $parametrs, $vk_access_token);
            
            $result_members     = json_decode($response_members[0]);
            $result_posts       = json_decode($response_posts[0]);

            if (isset($result_posts->response) && isset($result_posts->response->items)) {
                $result_posts   = $result_posts->response->items;
            } else {
                throw new ErrorException("result_posts doesn't contain information");
            }

            if (isset($result_members->response) && isset($result_members->response->count)) {
                $subscribers   = $result_members->response->count;
            } else {
                $subscribers = 0;
                // throw new ErrorException("result_members doesn't contain information");
            }

            $result_writing_group = write_to_db('laravel.groups', ['group_id', $id_group], ['name' => $name, 'link' => $response_members[1], 'group_id' => $id_group, 'user_id' => $user_id, 'timestamp' => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours'))]);
            $likes = $reposts = $views = $comments = 0;
            $countdown_date = ($request->date > 0) ? $request->date : 1; // Количество дней, за которое загребаем статистику 
            foreach ($result_posts as $now_post) {

                $date_post = (new DateTime())->setTimestamp($now_post->date);
                $days_ago = (new DateTime())->diff($date_post)->days;
                // dd($result_posts);
                if ($countdown_date  < $days_ago) {
                    continue;
                }

                $likes          += $now_post->likes->count;
                $reposts        += $now_post->reposts->count;
                $views          += $now_post->views->count;
                $comments       += $now_post->comments->count;
            }

            $data = [
                "likes"         => $likes,
                "reposts"       => $reposts,
                "views"         => $views,
                "cnt_comments"  => $comments,
                "subscribers"   => $subscribers,
                "timestamp"     => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours')),
                "group_id"      => $result_writing_group['id_record'],
                "time_interval" => $countdown_date
            ];

            $result_writing_posts = write_to_db("laravel.posts", ["group_id", $result_writing_group['id_record']], $data);
            $message = ($result_writing_posts["gradation"] < $result_writing_group["gradation"]) ? $result_writing_posts : $result_writing_group;

            return redirect('home')
                ->with(['message' => $message['text'], 'status' => $message['status']]);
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

            Log::error('user_id: ' . $user_id . '; ' . $error->getMessage() . '; url_brand: ' . $request->url_brand); // Логируем ошибку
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
        $groups = DB::select("select * from laravel.groups where user_id = ?;", [$user_id]);
        $txt_error = "";
        $message = ['text'=> '', 'status' => 0];

        if (count($groups) == 0) {
            return redirect('home')->with(['message' => 'у вас нет добавленных групп', 'status' => true]);
        }

        try {

            foreach ($groups as $group) {
                $last_post = DB::table('laravel.posts')
                    ->where('group_id', $group->id)
                    ->orderBy('timestamp', 'desc') 
                    ->first();
                $time_interval = $last_post-> time_interval;
                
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

                    $txt_error = $txt_error . " Ошибка подключения к группе: " . $group->name . " группа не обновлена;";

                    Log::error('user_id: ' . $user_id . ' ' . $txt_error . " Ошибка подключения к группе: " . $group->name . " код ошибки: " . $result_posts->error->error_code . " текст ошибки: " .$result_posts->error->error_msg ); // Логируем ошибку

                    continue;
                    // throw new ErrorException("result_posts doesn't contain information");
                }
                if (isset($result_members->response) && isset($result_members->response->count)) {
                    $subscribers   = $result_members->response->count;
                } else {
                    $txt_error = $txt_error . " Ошибка подключения к группе: " . $group->name . " группа не обновлена;";
                    continue;
                    // throw new ErrorException("result_members doesn't contain information");
                }

                $result_writing_group = write_to_db('laravel.groups', ['group_id', $group->group_id], ['timestamp' => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours'))]);

                $likes = $reposts = $views = $comments = 0;

                foreach ($result_posts as $index => $now_post) {
                    
                    $date_post = (new DateTime())->setTimestamp($now_post->date);  
                    $days_ago = (new DateTime())->diff($date_post)->days;
                                        
                    if ($time_interval < $days_ago) {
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
                }

                $data = [
                    "likes"         => $likes,
                    "reposts"       => $reposts,
                    "views"         => $views,
                    "cnt_comments"  => $comments,
                    "subscribers"   => $subscribers,
                    "timestamp"     => date('Y-m-d H:i', strtotime(date('Y-m-d H:i') . ' +7 hours')),
                    "group_id"      => $result_writing_group['id_record']
                ];

                $result_writing_posts = write_to_db("laravel.posts", ["group_id", $result_writing_group['id_record']], $data);

                $message = ($result_writing_posts["gradation"] < $result_writing_group["gradation"]) ? $result_writing_posts : $result_writing_group;
            }
            return redirect('home')
                ->with(['message' => $txt_error . " " . $message['text'], 'status' => $message['status']]);

        } catch (DecryptException $error) {
            // Ошибка декодирования:
            Log::error('user_id: ' . $user_id . '; Ошиббка декодирования: ' . $error->getMessage());
            return redirect('home')
                ->with(['message' => 'ошибка свсязанная с шифрованием токеном! Обратитесь в поддержку']);
            // dd('Ошибка декодирования: ' . $e->getMessage());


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
        // dd($id_group);
        $text = "";
        if (DB::table('laravel.posts')->where('group_id', $id_group)->first() != null) {
            $deleted_posts = DB::table('laravel.posts')->where('group_id', $id_group)->delete();
            $text = $text . "посты группы удалены; ";
            $status1 = true;
        } else {
            $text = $text . "посты группы не были удалены; ";
            $status1 = false;
        }
        if (DB::table('laravel.groups')->where('id', $id_group)->first() != null) {
            $deleted_group = DB::table('laravel.groups')->where('id', $id_group)->delete();
            $text = $text . "группа удалена; ";
            $status2 = true;
        } else {
            $text = $text . "группа не была удалена; ";
            $status2 = false;
        }

        $message['status'] = $status1 && $status2;

        return redirect('home')
            ->with(['message' => $text]);
    }
}
