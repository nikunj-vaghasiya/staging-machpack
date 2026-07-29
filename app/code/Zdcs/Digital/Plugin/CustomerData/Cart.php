<?php

namespace Zdcs\Digital\Plugin\CustomerData;

class Cart
{
    public function afterGetSectionData(\Magento\Framework\DataObject $subject, $result)
    {
        //Re-order the cart items
        $items = array_reverse($result['items']);
        $bulkyItem = [];
        $cartonQty = [];
        foreach ($items as $item) {
            if ($item->getBulkyItem()) {
                $result['bulky_item'] = $bulkyItem['Bulky Item'];
            }
            if ($item->getCartonQty()) {
                $result['carton_qty'] = $item->getCartonQty();
            }
        }
        $result['items'] = $items;
        return $result;
    }
}
