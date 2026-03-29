<?php
namespace App\Repository;

use App\Entity\Message;
use App\Notification\Email;
use App\Notification\Sms;
use App\Notification\Fcm;
use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;

class RabbitMQRepository
{
    private AMQPStreamConnection $connection;
    private string $exchangeName;

    public function __construct(AMQPStreamConnection $connection, string $exchangeName)
    {
        $this->connection = $connection;
        $this->exchangeName = $exchangeName;
    }

    private function initQueue(string $serviceName): AMQPChannel
    {
        $channel = $this->connection->channel();
        
        // 1. Deklarasi Exchange
        $channel->exchange_declare($this->exchangeName, 'fanout', false, true, false);
        
        // 2. PERBAIKAN: Ubah parameter $passive (ke-2) menjadi false, dan $durable (ke-3) menjadi true
        [$queueName, ,] = $channel->queue_declare($serviceName, false, true, false, false);
        
        // 3. Bind antrean ke Exchange
        $channel->queue_bind($queueName, $this->exchangeName);
        
        return $channel;
    }

    public function consumeSms(callable $callback, string $serviceName): void
    {
        $this->consume($callback, $serviceName, Sms::class);
    }

    public function consumeFcm(callable $callback, string $serviceName): void
    {
        $this->consume($callback, $serviceName, Fcm::class);
    }

    public function consumeEmail(callable $callback, string $serviceName): void
    {
        $this->consume($callback, $serviceName, Email::class);
    }

    private function consume(callable $callback, string $serviceName, string $type): void
    {
        $channel = $this->initQueue($serviceName);
        $channel->basic_consume($serviceName, '', false, false, false, false, function ($msg) use ($serviceName, $type, $callback) {
            /** @var \PhpAmqpLib\Message\AMQPMessage $msg */
            $message = Message::fromJson($msg->body);
            if (!$message) {
                echo "[$serviceName] Failed to unmarshal message: {$msg->body}\n";
                $msg->nack(false, false);
                return;
            }
            echo "[$serviceName] Received message: " . json_encode($message, JSON_UNESCAPED_SLASHES) . "\n";

            if ($type === Sms::class) {
                Sms::send($message);
            } elseif ($type === Fcm::class) {
                Fcm::send($message);
            } elseif ($type === Email::class) {
                Email::send($message);
            }

            $msg->ack();
            ($callback)();
        });

        while ($channel->is_consuming()) {
            $channel->wait();
        }
    }
}