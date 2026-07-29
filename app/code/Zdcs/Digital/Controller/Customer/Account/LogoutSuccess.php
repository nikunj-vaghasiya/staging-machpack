<?php
/**
 *
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Zdcs\Digital\Controller\Customer\Account;

use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class LogoutSuccess extends \Magento\Customer\Controller\Account\LogoutSuccess
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        \Magento\Framework\View\Page\Config $pageConfig
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->_pageConfig = $pageConfig;
        parent::__construct($context, $resultPageFactory);
    }

    /**
     * Logout success page
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $this->_pageConfig->getTitle()->set('You are signed out');
        return $resultPage;
    }
}
