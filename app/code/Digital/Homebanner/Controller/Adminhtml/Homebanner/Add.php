<?php

namespace Digital\Homebanner\Controller\Adminhtml\Homebanner;

use Magento\Framework\Controller\ResultFactory;

class Add extends \Magento\Backend\App\Action
{
    public function execute()
    {
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $resultPage->getConfig()->getTitle()->prepend(__('Add New Banner'));
        return $resultPage;
    }
    
    /**
     * @inheritdoc
     */
    protected function _isAllowed()
    {
        return true;
    }
}
