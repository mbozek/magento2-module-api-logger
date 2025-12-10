<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Model;

use MBk\ApiLogger\Api\Data\LogInterface;
use MBk\ApiLogger\Model\ResourceModel\Log as LogResource;
use Magento\Framework\Model\AbstractModel;

class Log extends AbstractModel implements LogInterface
{
    protected function _construct()
    {
        $this->_init(LogResource::class);
    }
}
