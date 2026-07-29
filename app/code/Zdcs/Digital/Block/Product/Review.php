<?php

namespace Zdcs\Digital\Block\Product;

class Review extends \Magento\Review\Block\Product\Review
{
    /**
     * Set tab title
     *
     * @return void
     */
    public function setTabTitle()
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $product = $objectManager->create('Magento\Catalog\Model\Product')->load($this->getProductId());
        $reviewFactory = $objectManager->create('Magento\Review\Model\Review');
        $storeId = $this->_storeManager->getStore()->getId();
        $reviewFactory->getEntitySummary($product, $storeId);
        $ratingSummary = $product->getRatingSummary()->getRatingSummary();
        $ratingCount = $ratingSummary * 5 / 100; 
        $title = $this->getCollectionSize()
            ? __('Reviews - %1', '<span class="counter">' . $ratingCount . ' / 5'. '</span>')
            : __('Reviews');
        $this->setTitle($title);
    }
}