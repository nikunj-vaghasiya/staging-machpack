<?php

namespace Zdcs\Digital\Block\Product;

class Featureproduct extends \Magento\Catalog\Block\Product\AbstractProduct
{
    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory,
        \Magento\Catalog\Model\Product\Visibility $catalogProductVisibility,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magento\Catalog\Block\Product\ListProduct $listProduct,
        array $data = []
    ) {
        $this->_productCollectionFactory = $productCollectionFactory;
        $this->_catalogProductVisibility = $catalogProductVisibility;
        $this->httpContext = $httpContext;
        $this->listProduct = $listProduct;
        parent::__construct($context, $data);
    }

    public function getFeatureProductCollection()
    {
        $collection = $this->_productCollectionFactory->create();
        $collection->addAttributeToSelect(['name', 'sku', 'small_image', 'price', 'special_price', 'on_sale']);
        $collection->setVisibility($this->_catalogProductVisibility->getVisibleInCatalogIds());
        $collection->addFieldToFilter('feature_product', ['eq' => 1]);
        $collection->setOrder('entity_id', 'DESC');
        $collection->setPageSize(5);
        $collection->getSelect()->limit(5);
        $collection->setCurPage(1);
        $collection->load();
        return $collection;
    }

    public function getAddToCartPostParams($product)
    {
        return $this->listProduct->getAddToCartPostParams($product);
    }
}
