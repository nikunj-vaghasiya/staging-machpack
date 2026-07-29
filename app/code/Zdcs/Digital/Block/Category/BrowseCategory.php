<?php
namespace Zdcs\Digital\Block\Category;

class BrowseCategory extends \Magento\Framework\View\Element\Template
{
    /**
     *
     * @var \Magento\Catalog\Model\CategoryFactory
     */
    protected $_categoryFactory;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Catalog\Model\CategoryFactory $categoryFactory,
        \Magento\Store\Model\StoreManagerInterface $StoreManagerInterface,
        \Magento\Catalog\Model\ResourceModel\Category\CollectionFactory $categoryCollection
    ) {
        parent::__construct($context);
        $this->_categoryFactory = $categoryFactory;
        $this->storeManagerInterface = $StoreManagerInterface;
        $this->categoryCollection = $categoryCollection;
    }

    public function getChildCategory()
    {
        $storeId = $this->storeManagerInterface->getStore()->getId();
        $rootCatId = $this->storeManagerInterface->getStore()->getRootCategoryId();
        $category = $this->_categoryFactory->create();
        $category = $category->setStoreId($storeId)->load($rootCatId);
        $collection = $this->categoryCollection->create()
            ->addAttributeToSelect('*')
            ->addAttributeToSelect(['name','url_key','is_active','submenu_image'])
            ->addAttributeToFilter('level', 3)
            ->addAttributeToFilter('is_active', ['eq' => 1])
            ->addAttributeToFilter('name', ['neq' => null])
            ->addAttributeToFilter('url_key', ['neq' => null])
            ->addAttributeToFilter('submenu_image', ['neq' => null])
            ->addAttributeToFilter('entity_id', ['neq' => 10])
            ->setPageSize(8);

        return $collection;
    }

    public function getCategoryImageUrl($carImage = '')
    {
        $catImgName = $carImage ?? 'no-img.png';
        $mediaUrl = $this->storeManagerInterface
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_WEB);
        return $mediaUrl . $catImgName;
    }
}
