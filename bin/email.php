#!/usr/bin/env php
<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Config;
use App\RabbitMQ\Connection as RabbitConnection;
use App\Repository\RabbitMQRepository;
use App\UseCase\MessageUseCase;

$dotenvFile = __DIR__ . '/../.env';
if (file_exists($dotenvFile)) {
    (Dotenv\Dotenv::createImmutable(__DIR__ . '/../'))->load();
}

$config = new Config();
$config->serviceName = 'EMAIL';

echo "[{$config->serviceName}] Listening for messages...\n";

$connection = RabbitConnection::create($config->rabbitmqUrl);
$repo = new RabbitMQRepository($connection, $config->exchangeName);
$useCase = new MessageUseCase($repo);

$useCase->consumeMessagesEmail($config->serviceName);