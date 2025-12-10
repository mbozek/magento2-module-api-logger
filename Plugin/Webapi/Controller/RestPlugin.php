<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Plugin\Webapi\Controller;

use Magento\Framework\App\RequestInterface;
use Magento\Webapi\Controller\Rest;
use MBk\ApiLogger\Service\LogManager;

class RestPlugin
{
    public function __construct(
        protected LogManager $logManager
    ) {}

    public function afterDispatch(
        Rest $subject,
        $result,
        RequestInterface $request
    ) {
        $this->logManager->log($request, $result);

        return $result;
    }
}
