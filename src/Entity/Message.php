<?php
namespace App\Entity;

class Message
{
    public string $order_id;
    public string $user_id;
    public string $content;
    public string $timestamp;

    public static function fromJson(string $body): ?self
    {
        $data = json_decode($body, true);
        if (!is_array($data)) {
            return null;
        }

        $req = ['order_id', 'user_id', 'content', 'timestamp'];
        foreach ($req as $f) {
            if (!array_key_exists($f, $data)) {
                return null;
            }
        }

        $m = new self();
        $m->order_id = (string)$data['order_id'];
        $m->user_id = (string)$data['user_id'];
        $m->content = (string)$data['content'];
        $m->timestamp = (string)$data['timestamp'];
        return $m;
    }
}