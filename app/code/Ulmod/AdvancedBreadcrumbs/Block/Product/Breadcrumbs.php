<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */

namespace Ulmod\AdvancedBreadcrumbs\Block\Product;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Helper\Data;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\Store;
use Magento\Framework\Registry;
use Ulmod\AdvancedBreadcrumbs\Model\Config;

class Breadcrumbs extends Template
{
    /**
     * Catalog
     *
     * @var Data
     */
    protected $_catalogData = null;

    /**
     * @var Config
     */
    protected $config;

    /**
     * @param Context $context
     * @param Data $catalogData
     * @param Config $config
     * @param Registry $registry
     * @param array $data
     */
    public function __construct(
        Context $context,
        Data $catalogData,
        Config $config,
        Registry $registry,
        array $data = []
    ) {
        $this->_catalogData = $catalogData;
        $this->registry = $registry;
        $this->config = $config;
        parent::__construct($context, $data);
    }

    /**
     * Is SEO Breadcrumbs enabled
     *
     * @param int|null $storeId
     * @return boolean
     */
    public function isSeoBreadcrumbsEnabled($storeId = null)
    {
         return $this->config->isSeoBreadcrumbsEnabled($storeId);
    }
    
    /**
     * Prepare breadcrumb path in product page
     *
     * @return array
     */
    public function getProductBreadcrumbPath()
    {
        $productCrumbs = [];
        
        $productCrumbs[] = [
            'label' => 'Home',
            'title' => 'Go to Home Page',
            'link' => $this->_storeManager->getStore()->getBaseUrl()
        ];

        $rootCategoryId = $this->_storeManager->getStore()->getRootCategoryId();

        $path = $this->_catalogData->getBreadcrumbPath();
        $product = $this->registry->registry('current_product');
        $categoryCollection = clone $product->getCategoryCollection();
        $categoryCollection->clear();

        $categoryCollection->addAttributeToSort(
            'level',
            $categoryCollection::SORT_ORDER_DESC
        )->addAttributeToFilter(
            'path',
            ['like' => "1/" . $rootCategoryId . "/%"]
        );

        $categoryCollection->setPageSize(1);

        $categoriesCrumbs = $categoryCollection->getFirstItem()->getParentCategories();
        foreach ($categoriesCrumbs as $category) {
            $productCrumbs[] = [
                'label' => $category->getName(),
                'title' => $category->getName(),
                'link' => $category->getUrl()
            ];
        }
        
        $productCrumbs[] = [
                'label' => $product->getName(),
                'title' => $product->getName(),
                'link' => ''
        ];
                
        return $productCrumbs;
    }
}
