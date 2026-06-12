<?php
namespace App\Services;

class RabbitMQPublisher
{
    public static function publish(string $queue, array $payload): void
    {
        $log = date('Y-m-d H:i:s') . " | Queue: $queue | " . json_encode($payload) . "\n";
        file_put_contents(WRITEPATH . 'logs/rabbitmq.log', $log, FILE_APPEND);
    }
}