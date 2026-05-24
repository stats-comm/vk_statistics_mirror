<?php

namespace App\Http\Controllers;


use App\Jobs\ProcessVkMetrics;
use App\Jobs\CollectGroupInfoJob;

use App\Models\Job;
use App\Notifications\UserNotification;
use App\ViewModels\GroupsViewModel;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

use NotificationService;
use Illuminate\Support\Facades\Log;
use App\Exceptions\ErrorException;


class MetricsController extends Controller
{
    private $databaseName;

    public function __construct()
    {
        $this->databaseName = env('DB_DATABASE');
    }

    // перейти на страницу управления группами
    public function index()
    {
        show_defects();
        $ViewModel = new GroupsViewModel(auth()->user());

        return view('app.groups', $ViewModel->toArray());
    }

    // динамический поиск группы 
    public function search(Request $request)
    {
        $query = $request->input('q');

        // Валидация
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $user = Auth::user();

        try {
            // Получаем токен пользователя (как в методе store)
            $vk_access_token = Crypt::decrypt($user->vk_access_token);
            $vk_access_token = json_decode($vk_access_token, true);

            // Параметры поиска групп VK
            $params = [
                'q' => $query,
                'type' => 'group',
                'count' => 10,
                'v' => '5.199',
            ];

            $paramString = http_build_query($params);
            // Используем ту же функцию, что и в store
            $response = connect_to_vk_api('groups.search', $paramString, $vk_access_token);
            $data = json_decode($response[0]);

            $groups = [];
            if (isset($data->response->items)) {
                foreach ($data->response->items as $group) {
                    $groups[] = [
                        'id' => $group->id,
                        'name' => $group->name,
                        'screen_name' => $group->screen_name,
                        'photo' => $group->photo_50 ?? null,
                    ];
                }
            }

            return response()->json($groups);

        } catch (\Exception $e) {
            Log::error('VK Group Search Error: '.$e->getMessage(), [
                'user_id' => $user->id,
                'query' => $query,
            ]);

            return response()->json(['error' => 'Ошибка поиска'], 500);
        }
    }

    // добавить новую группу пользователю
    public function store(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->id;

        $users_groups = get_users_group($user_id);

        if ($user->allowed_count_groups != 0 && $user->allowed_count_groups <= count($users_groups)) {
            NotificationService::notifyOnce($user, new UserNotification('Допущен лимит по количеству групп'));
            return redirect('home');
        }

        try {
            $validation_response = Validator::make($request->all(), [
                'url_group' => 'required|url|max:2083',
            ], [
                'url_group.required' => "Поле 'URL группы' обязательно для заполнения.",
                'url_group.url' => "Поле 'URL группы' должно содержать корректную ссылку.",
                'url_group.max' => "Поле 'URL группы' не должно превышать 2083 символов.",

            ]);

            $validation_response->validate();
            $url_group = $request->url_group;
        
            if (strpos($url_group, 'https://vk.com/') !== false || strpos($url_group, 'http://vk.com/') !== false) {
                $parsed_url = parse_url($url_group);
                $path = $parsed_url['path'];
                $vk_group_id = ltrim($path, '/');
            } else {
                $vk_group_id = $url_group;
            }
            $vk_access_token = Crypt::decrypt($user->vk_access_token);
            $vk_access_token = json_decode($vk_access_token, true);

            CollectGroupInfoJob::dispatch(
                    $vk_group_id,
                    $vk_access_token,
                    $user_id
                )->onQueue('CollectGroupInfoJob');
            NotificationService::notifyOnce($user, new UserNotification('Группа добавлена к обновлению'));

        } catch (ValidationException $error) {

            foreach ($error->errors() as $er) {
                NotificationService::notifyOnce($user, new UserNotification($er[0]));
            }
        } catch (DecryptException $error) {
            del_vk_token($user);
            Log::error('user_id: '.$user_id.'; Ошибка декодирования: '.$error->getMessage());
            NotificationService::notifyOnce($user, new UserNotification('Ошибка расшифровки токена. Попробуйте обновить токен доступа.'));

        } catch (ErrorException $error) {
            Log::error('user_id: '.$user_id.'; '.$error->getMessage().'; url_group: '.$request->url_group); // Логируем ошибку
            NotificationService::notifyOnce($user, new UserNotification('Ошибка при записи группы'));
        } finally {
            return redirect('home');
        }
    }

    // удалить группу
    public function delete($id_group)
    {
        $user = Auth::user();

        DB::table('users_groups')
            ->where('group_id', $id_group)
            ->where('user_id', $user->id)
            ->delete();

        NotificationService::notifyOnce($user, new UserNotification('Метрики удалены'));

        return redirect('home');
    }
}
