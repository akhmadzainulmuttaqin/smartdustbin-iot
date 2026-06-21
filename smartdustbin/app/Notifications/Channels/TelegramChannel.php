<?php

namespace App\Notifications\Channels;

use App\Services\TelegramService;
use Illuminate\Notifications\Notification;

class TelegramChannel
{
    protected $telegram;

    public function __construct(TelegramService $telegram)
    {
        $this->telegram = $telegram;
    }

    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        if (!$chatId = $notifiable->routeNotificationFor('telegram', $notification)) {
            return;
        }

        $message = $notification->toTelegram($notifiable);

        if ($message) {
            $this->telegram->sendMessage($chatId, $message);
        }
    }
}
