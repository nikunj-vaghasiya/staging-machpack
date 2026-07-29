<?php

namespace Zdcs\Digital\Plugin\CustomerData;

use Magento\Quote\Model\Quote\Item;

class DefaultItem
{
    public function __construct(
        \Zdcs\Digital\Helper\Data $helper
    ) {
        $this->_helper = $helper;
    }
    public function aroundGetItemData($subject, \Closure $proceed, Item $item)
    {
        $data = $proceed($item);
        $product = $item->getProduct();
        $isBulkyItem = $product->getBulkyItem();
        
        if ($product && $product->getTypeId() == 'grouped') {
            $isBulkyItem = $this->_helper->getBulkyItemFromChild($product);
        }
        
        $atts = [
            "has_bulky_item" => $isBulkyItem
        ];

        return array_merge($data, $atts);
    }
}
