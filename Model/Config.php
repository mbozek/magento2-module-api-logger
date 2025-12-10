<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;

class Config
{
    protected const XML_CONFIG_API_LOGGING_ENABLED = 'webapi/logging/enabled';

    public function __construct(
        protected ScopeConfigInterface $scopeConfig,
    ) {}

    public function getIsEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_CONFIG_API_LOGGING_ENABLED);
    }
}
