<?php

namespace Digital\Service\Controller\Adminhtml\Index;

use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends \Magento\Backend\App\Action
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
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }
    
    /**
     * Check the permission to run it
     *
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Digital_Service::manage');
    }

    /**
     * Service List action
     *
     * @return void
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu(
            'Digital_Service::manage'
        )->addBreadcrumb(
            __('Home-Explore'),
            __('Home-Explore')
        )->addBreadcrumb(
            __('Home-Explore'),
            __('Home-Explore')
        );
        $resultPage->getConfig()->getTitle()->prepend(__('Manage Explore Section'));
        return $resultPage;
    }
}
