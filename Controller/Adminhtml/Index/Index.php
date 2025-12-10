<?php

declare(strict_types=1);

namespace MBk\ApiLogger\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'MBk_ApiLogger::api_logging';

    public function __construct(
        Context $context,
        protected PageFactory $resultPageFactory,
    ) {
        parent::__construct($context);
    }

    public function execute(): ResultInterface
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('system_api_logging');
        $resultPage->addBreadcrumb(__('API Logs'), __('API Logs'));
        $resultPage->getConfig()->getTitle()->prepend(__('API Logs'));

        return $resultPage;
    }
}
