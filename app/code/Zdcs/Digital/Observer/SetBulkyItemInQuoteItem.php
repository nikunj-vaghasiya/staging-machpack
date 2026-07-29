<?php
namespace Zdcs\Digital\Observer;

use Magento\Framework\Event\ObserverInterface;

class SetBulkyItemInQuoteItem implements ObserverInterface
{
    public function __construct(
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Zdcs\Digital\Helper\Data $helper
    ) {
        $this->_customerSession = $customerSession;
        $this->_checkoutSession = $checkoutSession;
        $this->_helper = $helper;
    }

    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $product = $observer->getProduct();
        $isBulkyItem = $product->getBulkyItem();
        if ($product && $product->getTypeId() == 'grouped') {
            $isBulkyItem = $this->_helper->getBulkyItemFromChild($product);
        }
        $quoteItem = $observer->getQuoteItem();

        if ($quoteItem) {
            $quoteItem->setBulkyItem($isBulkyItem);
        }
    }
}
