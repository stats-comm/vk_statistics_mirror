<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

use App\Repositories\GroupsRepository;
use function PHPUnit\Framework\returnSelf;

class NotificationService
{
    public function __construct(protected GroupsRepository $repository) {}

    public function getUnread(User $user) {
        $notifications = $user->unreadNotifications;
        
        foreach ($notifications as $notification) {
            $notification->markAsRead();
        }
        return $notifications;    
    }


    public function notifyOnce($notifiable, Notification $notification, string $uniqueKey = 'message')
    {   
        $data = $notification->toArray($notifiable);

        $exists = DB::table('notifications')
            ->where('notifiable_id', $notifiable->id)
            ->where('notifiable_type', get_class($notifiable))
            ->whereNull('read_at')
            ->where("data->$uniqueKey", $data[$uniqueKey] ?? null)
            ->exists();

        if ($exists) {
            // Log::info("Уведомление уже существует, повторно не отправляем.");
        } else {
            Log::info("Отправляем новое уведомление: " . json_encode($data));
            $notifiable->notify($notification);

        }
    }
}
