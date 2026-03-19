<?php

namespace App\Action;

use App\Core\Logging\LoggerTrait;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

abstract class BaseAction extends AbstractController
{
    use LoggerTrait;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }
}

