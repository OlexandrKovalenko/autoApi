<?php

namespace App\Core\Logging;

use Monolog\LogRecord;

class ContextProcessor
{
    public function __construct(
        private readonly RequestContextStorage $requestContextStorage
    ) {
    }

    public function __invoke(LogRecord $record): LogRecord
    {
        $contextData = $this->requestContextStorage->all();

        $record->extra = array_merge($record->extra ?? [], $contextData);

        return $record;
    }
}

