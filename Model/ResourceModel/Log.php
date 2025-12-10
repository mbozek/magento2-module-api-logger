<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Model\ResourceModel;

use MBk\ApiLogger\Api\Data\LogInterface;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Log extends AbstractDb
{
    protected function _construct()
    {
        $this->_init(LogInterface::TABLE_NAME, LogInterface::FIELD_ID);
    }
}
