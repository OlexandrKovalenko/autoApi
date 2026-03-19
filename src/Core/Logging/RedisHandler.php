<?php

namespace App\Core\Logging;

use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Logger;
use Monolog\LogRecord;
use Predis\Client;

class RedisHandler extends AbstractProcessingHandler
{
    private Client $client;
    private string $listKey = 'logs';

    public function __construct(string $redisUrl, int $level = Logger::DEBUG, bool $bubble = true)
    {
        parent::__construct($level, $bubble);

        $this->client = new Client($redisUrl);
    }

    protected function write(LogRecord $record): void
    {
        $payload = [
            'datetime'   => $record->datetime instanceof \DateTimeInterface
                ? $record->datetime->format(\DateTimeInterface::ATOM)
                : null,
            'channel'    => $record->channel ?? null,
            'level'      => $record->level->value ?? null,
            'level_name' => $record->level->name ?? null,
            'message'    => $record->message ?? null,
            'context'    => $record->context ?? [],
            'extra'      => $record->extra ?? [],
        ];

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            return;
        }

        $this->client->rpush($this->listKey, [$json]);
    }
}

