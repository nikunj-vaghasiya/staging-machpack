<?php

namespace Zdcs\Digital\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class LayoutLoadBeforeObserver implements ObserverInterface
{

    public function __construct(
        \Zdcs\Digital\Helper\Data $helper
    ) {
        $this->_helper = $helper;
    }
    
    public function execute(Observer $observer)
    {
        $layout = $observer->getLayout();
        
        $isLogin = $this->_helper->isCustomerLogin();
        if ($isLogin) {
            $layout->getUpdate()->addHandle('login_handle');
        } else {
            $layout->getUpdate()->addHandle('guest_handle');
        }
    }
}
