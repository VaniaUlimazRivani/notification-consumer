<?php
namespace App;

class Config
{
    public string $rabbitmqUrl;
    public string $exchangeName;
    public string $serviceName;

    public function __construct()
    {
        $this->rabbitmqUrl = getenv('RABBITMQ_URL') ?: 'amqp://guest:guest@localhost:5672/';
        $this->exchangeName = getenv('EXCHANGE_NAME') ?: 'notifications';
        $this->serviceName = getenv('SERVICE_NAME') ?: 'UNKNOWN';
    }
}