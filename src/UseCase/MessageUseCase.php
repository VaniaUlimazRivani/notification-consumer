<?php
namespace App\UseCase;

use App\Repository\RabbitMQRepository;

class MessageUseCase
{
    private RabbitMQRepository $repository;

    public function __construct(RabbitMQRepository $repository)
    {
        $this->repository = $repository;
    }

    public function consumeMessagesSms(string $serviceName): void
    {
        $this->repository->consumeSms(fn() => null, $serviceName);
    }

    public function consumeMessagesFcm(string $serviceName): void
    {
        $this->repository->consumeFcm(fn() => null, $serviceName);
    }

    public function consumeMessagesEmail(string $serviceName): void
    {
        $this->repository->consumeEmail(fn() => null, $serviceName);
    }
}