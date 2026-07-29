<?php
namespace Digital\Bookservice\Controller\Adminhtml\Index;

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
        return $this->_authorization->isAllowed('Digital_Bookservice::bookservice_manage');
    }

    /**
     * Bookservice List action
     *
     * @return void
     */

    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu(
            'Digital_Bookservice::bookservice_manage'
        )->addBreadcrumb(
            __('Bookservice'),
            __('Bookservice')
        )->addBreadcrumb(
            __('Manage Bookservice'),
            __('Manage Bookservice')
        );
        $resultPage->getConfig()->getTitle()->prepend(__('Book a service Enquiries'));
        return $resultPage;
    }
}
