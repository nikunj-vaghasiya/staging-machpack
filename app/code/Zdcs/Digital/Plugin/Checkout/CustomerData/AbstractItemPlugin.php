<?php
namespace Zdcs\Digital\Plugin\Checkout\CustomerData;

class AbstractItemPlugin
{
    public function afterGetItemData(
        \Magento\Checkout\CustomerData\AbstractItem $subject,
        array $result,
        \Magento\Quote\Model\Quote\Item $item
    ) {
        $result['carton_qty'] = $item->getProduct()->getCartonQty() ?? 1;
        return $result;
    }
}
?>