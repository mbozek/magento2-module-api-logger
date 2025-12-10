<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Service;

use Magento\Framework\App\RequestInterface;
use MBk\ApiLogger\Model\Config;
use MBk\ApiLogger\Model\LogRepository;
use Psr\Log\LoggerInterface;

class LogManager
{
    public function __construct(
        protected Config $config,
        protected LoggerInterface $logger,
        protected LogRepository $logRepository
    ) {}

    public function log(RequestInterface $request, $response): void
    {
        if (!$this->config->getIsEnabled()) {
            return;
        }

        try {
            $log = $this->logRepository->getEmpty();
            $log->setEndpointUrl($request->getPathInfo());
            $log->setMethod($request->getMethod());
            $log->setClientIp($request->getClientIp());
            $log->setException($this->getException($response));

            $this->logRepository->save($log);
        } catch(\Exception $e) {
            $this->logger->error($e->getMessage());
        }
    }

    protected function getException($response): string
    {
        $exceptions = $response->getException();

        $messages = [];
        foreach ($exceptions as $exception) {
            $messages[] = $exception->getMessage();
        }

        return implode(' | ', $messages);
    }
}
