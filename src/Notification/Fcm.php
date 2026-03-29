<?php
namespace App\Notification;

use App\Entity\Message;

class Fcm
{
    public static function send(Message $message): void
    {
        echo "[FCM] sending fcm ... {$message->content}\n";
    }
}