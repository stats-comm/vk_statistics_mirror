<?php

namespace App\Http\Controllers;

use App\Exceptions\ErrorException;
use App\Jobs\ProcessVkMetrics;
use App\Models\Job;
use App\Notifications\UserNotification;
use App\ViewModels\GroupsViewModel;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use NotificationService;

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
        $id_group = 0;
        $user = Auth::user();
        $user_id = $user->id;

        $users_groups = get_users_group($user_id);

        if ($user->allowed_count_groups != 0 && $user->allowed_count_groups <= count($users_groups)) {
            $success = NotificationService::notifyOnce($user, new UserNotification('Допущен лимит по количеству групп'));

            return redirect('home');
        }

        try {
            $validation_response = Validator::make($request->all(), [
                'url_group' => 'required|url|max:2083',
                // 'date' => 'required|integer|min:1',
            ], [
                'url_group.required' => "Поле 'URL группы' обязательно для заполнения.",
                'url_group.url' => "Поле 'URL группы' должно содержать корректную ссылку.",
                'url_group.max' => "Поле 'URL группы' не должно превышать 2083 символов.",
                // 'date.required'         => "Поле 'Дни' обязательно для заполнения.",
                // 'date.integer'          => "Поле 'Дни' должно быть числом.",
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

            $parametrs = "group_id=$vk_group_id&v=5.199";
            $info_bygroup = connect_to_vk_api('groups.getById', $parametrs, $vk_access_token);
            $info_bygroup = json_decode($info_bygroup[0]);

            if (isset($info_bygroup->response) && isset($info_bygroup->response->groups)) {
                $info_bygroup = $info_bygroup->response->groups[0];

                $vk_group_name = $info_bygroup->name;
                $link = $request->url_group;
                $vk_group_id = $info_bygroup->id;
                $screen_name = $info_bygroup->screen_name;
                $is_closed = $info_bygroup->is_closed;

                $group_data = [
                    'name' => $vk_group_name,
                    'link' => $link,
                    'vk_group_id' => $vk_group_id,
                    'screen_name' => $screen_name,
                    'is_closed' => $is_closed,
                ];

                $id_group = write_to_db('groups', ['vk_group_id' => $vk_group_id], $group_data);

            } else {
                $error_code = $info_bygroup->error->error_code;
                if ($error_code == 5) {
                    NotificationService::notifyOnce($user, new UserNotification('Ответ вк: токен не авторизирован. Попробуйте его сменить.'));

                    return redirect('home');
                } elseif ($error_code == 100) {
                    NotificationService::notifyOnce($user, new UserNotification('Группы с таким ид не существует, проверьте корректность ссылки.'));

                    return redirect('home');
                } else {
                    NotificationService::notifyOnce($user, new UserNotification('Произошла нефиксирванная ошибка обмена.'));

                    return redirect('home');
                }
            }

            $allowed_number_days = $user->get_allowed_number_days();
            $days = (int) ($request->date) >= $allowed_number_days ? $allowed_number_days : (int) $request->date;

            $date_end = date('Y-m-d');
            $date_start = date('Y-m-d', strtotime($date_end." - $days days"));

            // присвоение пользователю группы
            $date_for_users_groups = [
                'group_id' => $id_group,
                'user_id' => $user_id,
                'date_start' => $date_start,
                'date_end' => $date_end,
                'given_number_days' => $days,
                'update_shedule' => json_encode(['22:00']),
            ];
            write_users_group(env('DB_DATABASE'), $date_for_users_groups);

            // основные метрики
            // проверяем поставлена ли задача
            $queueExist = Job::exists($user_id, $id_group, 'metrics');
            if (! $queueExist) {

                $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $user_id, $days);
                $now_job_id = Queue::connection(config('queue.connection'))->pushOn('metrics', $job);
                // dispatch_sync($job);
                DB::table('jobs')
                    ->where('id', $now_job_id)
                    ->update(['user_id' => $user_id]);
                NotificationService::notifyOnce($user, new UserNotification('Задача сбора метрик поставлена'));
            } else {
                NotificationService::notifyOnce($user, new UserNotification('Задача сбора метрик уже стоит'));
            }
        } catch (ValidationException $error) {

            foreach ($error->errors() as $er) {
                NotificationService::notifyOnce($user, new UserNotification($er[0]));
            }
        } catch (DecryptException $error) {
            del_vk_token($user);
            Log::error('user_id: '.$user_id.'; Ошиббка декодирования: '.$error->getMessage());
            NotificationService::notifyOnce($user, new UserNotification('Ошибка расшифровки токена. Попробуйте обновить токен доступа.'));

        } catch (ErrorException $error) {
            Log::error('user_id: '.$user_id.'; '.$error->getMessage().'; url_group: '.$request->url_group); // Логируем ошибку
            NotificationService::notifyOnce($user, new UserNotification('Ошибка при записи группы'));
        } finally {
            return redirect('home');
        }
    }

    // обновить все группы
    public function update()
    {
        $user = Auth::user();

        try {
            $user_id = $user->id;
            $users_groups = get_users_group($user_id);

            if (count($users_groups) == 0) {
                NotificationService::notifyOnce($user, new UserNotification('У вас нет добавленных групп.'));

                return redirect('home');
            }

            $vk_access_token = Crypt::decrypt($user->vk_access_token);
            $vk_access_token = json_decode($vk_access_token, true);

            foreach ($users_groups as $group) {
                $days = $user->get_allowed_number_days();

                $now_group = DB::table('groups')
                    ->where('id', $group->group_id)
                    ->first();

                $id_group = $now_group->id;
                $screen_name = $now_group->screen_name;

                $queueExist = Job::exists($user_id, $id_group, 'metrics');
                if ($queueExist) {
                    NotificationService::notifyOnce($user, new UserNotification("Задача сбора метрик группы $screen_name уже стоит"));

                    continue;
                }

                $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $user_id, $days);
                $now_job_id = Queue::connection(config('queue.default'))->pushOn('metrics', $job);
                // dispatch_sync($job);
                DB::table('jobs')
                    ->where('id', $now_job_id)
                    ->update(['user_id' => $user_id]);
            }
            NotificationService::notifyOnce($user, new UserNotification('Задача обновления поставлена'));
        } catch (DecryptException $error) {
            // Ошибка декодирования:
            del_vk_token($user);
            Log::error('user_id: '.$user_id.'; Ошиббка декодирования: '.$error->getMessage());
            NotificationService::notifyOnce($user, new UserNotification('Ошибка расшифровки токена. Попробуйте обновить токен доступа.'));
        } catch (ErrorException $error) {
            Log::error('user_id: '.$user_id.'; Неизвестная ошибка: '.$error->getMessage()); // Логируем ошибку
            NotificationService::notifyOnce($user, new UserNotification('Неизвестная ошибка.'));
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
