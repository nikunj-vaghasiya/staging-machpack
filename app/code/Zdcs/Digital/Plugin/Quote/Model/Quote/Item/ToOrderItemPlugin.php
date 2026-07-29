<?php
namespace Zdcs\Digital\Plugin\Quote\Model\Quote\Item;

class ToOrderItemPlugin
{
    public function __construct(
        \Zdcs\Digital\Helper\Data $helper
    ) {
        $this->_helper = $helper;
    }

    public function aroundConvert(
        \Magento\Quote\Model\Quote\Item\ToOrderItem $subject,
        \Closure $proceed,
        \Magento\Quote\Model\Quote\Item\AbstractItem $item,
        $additional = []
    ) {
        /** @var $orderItem \Magento\Sales\Model\Order\Item */
        $orderItem = $proceed($item, $additional);
        $isBulkyItem = $item->getBulkyItem();
        if ($item && $item->getTypeId() == 'configurable') {
            $isBulkyItem = $this->_helper->getBulkyItemFromChild($item);
        }
        
        $orderItem->setBulkyItem($isBulkyItem);
        return $orderItem;
    }
}
