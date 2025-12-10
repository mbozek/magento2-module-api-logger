<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Model\ResourceModel\Log;

use MBk\ApiLogger\Model\Log as LogModel;
use MBk\ApiLogger\Model\ResourceModel\Log as LogResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(LogModel::class, LogResource::class);
    }
}
