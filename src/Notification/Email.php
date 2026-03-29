<?php
namespace App\Notification;

use App\Entity\Message;

class Email
{
    public static function send(Message $message): void
    {
        echo "[EMAIL] sending email ... {$message->content}\n";
    }
}