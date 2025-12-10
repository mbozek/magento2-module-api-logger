<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Model;

use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use MBk\ApiLogger\Api\Data\LogInterface;
use MBk\ApiLogger\Model\ResourceModel\Log as LogResource;

class LogRepository
{
    public function __construct(
        protected LogFactory $logFactory,
        protected LogResource $resource
    ) {}

    public function save(LogInterface $log): LogInterface
    {
        try {
            $this->resource->save($log);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__($exception->getMessage()));
        }

        return $log;
    }

    public function getById(int $logId): LogInterface
    {
        $log = $this->logFactory->create();
        $this->resource->load($log, $logId);

        if (!$log->getId()) {
            throw new NoSuchEntityException(__('Log with id "%1" does not exist.', $logId));
        }

        return $log;
    }

    public function getEmpty(): LogInterface
    {
        return $this->logFactory->create();
    }

    public function delete(LogInterface $log): bool
    {
        try {
            $this->resource->delete($log);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__($exception->getMessage()));
        }

        return true;
    }

    public function deleteById(int $logId): bool
    {
        return $this->delete($this->getById($logId));
    }
}
