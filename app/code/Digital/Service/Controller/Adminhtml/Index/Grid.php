<?php

namespace Digital\Service\Controller\Adminhtml\Index;

class Grid extends \Magento\Customer\Controller\Adminhtml\Index
{
    /**
     * Customer grid action
     *
     * @return void
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Digital_Service::manage');
    }

    public function execute()
    {
        /* @codingStandardsIgnoreStart */
        $this->_view->loadLayout(false);
        $this->_view->renderLayout();
        /* @codingStandardsIgnoreEnd */
    }
}
