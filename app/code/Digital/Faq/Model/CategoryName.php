<?php

namespace Digital\Faq\Model;

use Magento\Framework\Option\ArrayInterface;
use Digital\Faq\Model\CategoryFactory;

class CategoryName implements ArrayInterface
{
    protected $options;
    protected $categoryFactory;

    public function __construct(
        CategoryFactory $categoryFactory
    ) {
        $this->categoryFactory = $categoryFactory;
    }
    public function toOptionArray()
    {
        $sellerModel = $this->categoryFactory->create()->getCollection()
        ->addFieldToSelect(['category_id','title']);
        $options = [];
        if ($sellerModel->getSize()) {
            foreach ($sellerModel as $seller) {
                $options[] = [
                'label' => ucfirst($seller->getData('title')) ,
                'value' => $seller->getData('category_id')
                ];
            }
        }
        return $options;
    }
}
