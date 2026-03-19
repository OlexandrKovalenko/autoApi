<?php

namespace App\Core\Logging;

use Psr\Log\LoggerInterface;

trait LoggerTrait
{
    protected LoggerInterface $logger;

    public function logInfo(string $message, array $context = []): void
    {
        $this->logger->info($message, $this->normalizeContext($context));
    }

    public function logDebug(string $message, array $context = []): void
    {
        $this->logger->debug($message, $this->normalizeContext($context));
    }

    public function logError(string $message, array $context = []): void
    {
        $this->logger->error($message, $this->normalizeContext($context));
    }

    public function logNotice(string $message, array $context = []): void
    {
        $this->logger->notice($message, $this->normalizeContext($context));
    }

    private function normalizeContext(array $context): array
    {
        $normalizeValue = function (mixed $value) use (&$normalizeValue): mixed {
            if (is_object($value)) {
                return get_object_vars($value);
            }

            if (is_array($value)) {
                $normalized = [];
                foreach ($value as $k => $v) {
                    $normalized[$k] = $normalizeValue($v);
                }

                return $normalized;
            }

            return $value;
        };

        $normalizedContext = [];
        foreach ($context as $key => $value) {
            if (in_array($key, ['request_id', 'user_id', 'command', 'facade'], true)) {
                continue;
            }

            $normalizedContext[$key] = $normalizeValue($value);
        }

        return $normalizedContext;
    }
}

