<?php

namespace App\Action;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class MainAction extends BaseAction
{
    #[Route('/test-log', name: 'test_log', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $this->logInfo('test.info', ['test' => 123]);
        $this->logDebug('test.debug');
        $this->logError('test.error');

        return new JsonResponse(['status' => 'ok']);
    }
}

