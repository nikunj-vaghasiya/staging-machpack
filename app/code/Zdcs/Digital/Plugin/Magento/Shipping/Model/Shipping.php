<?php

namespace Zdcs\Digital\Plugin\Magento\Shipping\Model;

class Shipping
{
    protected $product;

    public function __construct(
        \Magento\Catalog\Model\ProductFactory $product
    ) {
        $this->product = $product;
    }

    public function aroundCollectCarrierRates(
        \Magento\Shipping\Model\Shipping $subject,
        \Closure $proceed,
        $carrierCode,
        $request
    ) {
        $noFreeShipping = false;
        $allItems = $request->getAllItems();
        foreach ($allItems as $item) {

            if ($item->getBulkyItem()) {
                $noFreeShipping = true;
            }
            /*@codingStandardsIgnoreStart*/
            if ($noFreeShipping && $carrierCode == 'freeshipping') {
                $request->setPackageValueWithDiscount($request->getPackageValueWithDiscount() - $item->getBaseRowTotal());
                continue;
            }
            /*@codingStandardsIgnoreEnd*/
            $result = $proceed($carrierCode, $request);
            return $result;
        }
    }
}
