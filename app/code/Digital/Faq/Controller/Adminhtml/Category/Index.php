<?php
/**
 * Copyright © 2015 Digital. All rights reserved.
 */

namespace Digital\Faq\Controller\Adminhtml\Category;

class Index extends \Digital\Faq\Controller\Adminhtml\Category
{
    /**
     * Items list.
     *
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Digital_Faq::category');
        $resultPage->getConfig()->getTitle()->prepend(__('Manage FAQ Category'));
        $resultPage->addBreadcrumb(__('Home'), __('Home'));
        $resultPage->addBreadcrumb(__('FAQ Category'), __('FAQ Category'));
        return $resultPage;
    }
}
