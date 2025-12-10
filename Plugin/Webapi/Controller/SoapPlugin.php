<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Plugin\Webapi\Controller;

use Magento\Framework\App\RequestInterface;
use Magento\Webapi\Controller\Soap;
use MBk\ApiLogger\Service\LogManager;

class SoapPlugin
{
    public function __construct(
        protected LogManager $logManager
    ) {}

    public function afterDispatch(
        Soap $subject,
        $result,
        RequestInterface $request
    ) {
        $this->logManager->log($request, $result);

        return $result;
    }
}
