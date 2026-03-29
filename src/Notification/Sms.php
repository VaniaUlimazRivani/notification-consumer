<?php
namespace App\Notification;

use App\Entity\Message;

class Sms
{
    public static function send(Message $message): void
    {
        echo "[SMS] sending sms ... {$message->content}\n";
    }
}