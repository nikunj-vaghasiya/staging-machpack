<?php

namespace Digital\Homeboxes\Controller\Adminhtml\Index;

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
        return $this->_authorization->isAllowed('Digital_Homeboxes::homeboxes');
    }

    /**
     * Homeboxes List action
     *
     * @return void
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu(
            'Digital_Homeboxes::homeboxes'
        )->addBreadcrumb(
            __('Home Boxes'),
            __('Home Boxes')
        )->addBreadcrumb(
            __('Manage Home Boxes'),
            __('Manage Home Boxes')
        );
        $resultPage->getConfig()->getTitle()->prepend(__('Manage Multipurpose Home-Boxes'));
        return $resultPage;
    }
}
