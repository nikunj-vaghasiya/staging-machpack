<?php
/**
 * Copyright © 2015 Digital. All rights reserved.
 */

namespace Digital\Faq\Controller\Adminhtml\Faq;

class Index extends \Digital\Faq\Controller\Adminhtml\Faq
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
        $resultPage->setActiveMenu('Digital_Faq::faq');
        $resultPage->getConfig()->getTitle()->prepend(__('Manage FAQ'));
        $resultPage->addBreadcrumb(__('Digital'), __('Digital'));
        $resultPage->addBreadcrumb(__('Faq'), __('FAQ'));
        return $resultPage;
    }
}
