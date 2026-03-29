<?php
namespace App\RabbitMQ;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use Exception;

class Connection
{
    public static function create(string $url): AMQPStreamConnection
    {
        $u = parse_url($url);
        if (!$u) {
            throw new Exception("Invalid RabbitMQ URL");
        }
        $host = $u['host'] ?? 'localhost';
        $port = $u['port'] ?? 5672;
        $user = $u['user'] ?? 'guest';
        $pass = $u['pass'] ?? 'guest';
        
        // PERBAIKAN: Pastikan vhost mengembalikan '/' jika path kosong
        $path = isset($u['path']) ? ltrim($u['path'], '/') : '';
        $vhost = $path === '' ? '/' : $path;
        
        return new AMQPStreamConnection($host, $port, $user, $pass, $vhost);
    }
}