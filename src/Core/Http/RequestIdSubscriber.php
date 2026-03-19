<?php

namespace App\Core\Http;

use App\Core\Logging\RequestContextStorage;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Uid\Uuid;

class RequestIdSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly RequestContextStorage $requestContextStorage
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 100],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $requestId = Uuid::v4()->toRfc4122();

        $this->requestContextStorage->set('request_id', $requestId);
        $this->requestContextStorage->set('user_id', null);
        $this->requestContextStorage->set('command', null);
        $this->requestContextStorage->set('facade', null);
    }
}

