<?php
/**
 * AdvancedBreadcrumbs
 *
 * @package     Ulmod_AdvancedBreadcrumbs
 * @author      Ulmod <support@ulmod.com>
 * @copyright   Copyright (c) 2016 Ulmod (http://www.ulmod.com/)
 * @license     http://www.ulmod.com/license-agreement.html
 */

namespace Ulmod\AdvancedBreadcrumbs\Plugin;

use Magento\Framework\App\RequestInterface;
use Ulmod\AdvancedBreadcrumbs\Model\Config;
use Magento\Catalog\Model\ResourceModel\Category\Collection as CategoryCollection;

class ExtendCategoryCollection
{
    /**
     * @var RequestInterface
     */
    protected $request;
    
    /**
     * @var Config
     */
    protected $config;

    /**
     * @var CategoryCollection
     */
    protected $categoryCollection;

    /**
     * @param RequestInterface $request
     * @param Config $config
     */
    public function __construct(
        RequestInterface $request,
        Config $config
    ) {
        $this->request = $request;
        $this->config = $config;
    }

    /**
     * Add additional attributes to product category collection
     *
     * @param \Magento\Catalog\Model\Product $product
     * @param CategoryCollection $result
     * @return CategoryCollection
     */
    public function afterGetCategoryCollection($product, $result)
    {
        $breadcrumbsEnabled = $this->config->isSeoBreadcrumbsEnabled();
        if (!$breadcrumbsEnabled) {
            return $result;
        }
        
        $fullactionName = $this->request->getFullActionName();
        if ($fullactionName != 'catalog_product_view') {
            return $result;
        }
        
        if (!($result instanceof CategoryCollection)) {
            return $result;
        }
        
        if (!is_object($product)) {
            return $result;
        }
        
        $id = $this->request->getParam('id');
        if ($product->getId() != $id) {
            return $result;
        }
        
        if ($this->categoryCollection === null) {
            $result->addAttributeToSelect(
                ['name', 'url_key', 'is_active']
            );
            if ($this->config->isUseCategoryBreadcrumbsPriority()) {
                $result->addAttributeToSelect(
                    Config::BREADCRUMBS_PRIORITY_CODE,
                    'left'
                );
            }
            $this->categoryCollection = $result;
        }
        return $result;
    }
}
