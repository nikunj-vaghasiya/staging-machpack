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
use Ulmod\AdvancedBreadcrumbs\Model\Source\Type;
use Ulmod\AdvancedBreadcrumbs\Model\Config;
use Magento\Framework\Registry;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Ulmod\AdvancedBreadcrumbs\Model\Category as ModelCategory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Catalog\Helper\Data as HelperCatalog;
use Magento\Framework\Data\Collection as DataCollection;
        
class ModifyBreadcrumbs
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
     * Breadcrumb Path cache
     *
     * @var string
     */
    protected $categoryPath;

    /**
     * @var CategoryCollectionFactory
     */
    protected $categoryCollectionFactory;

    /**
     * Product categories with parents after filters
     *
     * @var CategoryCollectionFactory
     */
    protected $filteredCategories;

    /**
     * @var ModelCategory
     */
    protected $modelCategory;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     *
     * @param RequestInterface $request
     * @param Config $config
     */
    public function __construct(
        RequestInterface $request,
        Config $config,
        Registry $coreRegistry,
        CategoryCollectionFactory $categoryCollectionFactory,
        ModelCategory $modelCategory,
        StoreManagerInterface $storeManager
    ) {
        $this->request = $request;
        $this->config = $config;
        $this->coreRegistry = $coreRegistry;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        $this->modelCategory = $modelCategory;
        $this->storeManager = $storeManager;
    }

    /**
     *
     * @param HelperCatalog $helperCatalog
     * @param \Closure $proceed
     * @return array|string
     */
    public function aroundGetBreadcrumbPath(
        HelperCatalog $helperCatalog,
        \Closure $proceed
    ) {
        $breadcrumbsEnabled = $this->config->isSeoBreadcrumbsEnabled();
        if (!$breadcrumbsEnabled) {
            return $proceed();
        }
        
        $breadcrumbsType = $this->config->getSeoBreadcrumbsType();
        if ($breadcrumbsType == Type::BREADCRUMBS_TYPE_DEFAULT
            && !$this->config->isUseCategoryBreadcrumbsPriority()
        ) {
            return $proceed();
        }
        
        $fullactionName = $this->request->getFullActionName();
        if ($fullactionName != 'catalog_product_view') {
            return $proceed();
        }

        $product = $helperCatalog->getProduct();
        if (!$product) {
            return $proceed();
        }
        
        $paramId = $this->request->getParam('id');
        if ($product->getId() != $paramId) {
            return $proceed();
        }
        
        if ($this->categoryPath) {
            return $this->categoryPath;
        }

         /** @var \Magento\Catalog\Model\Category $targetCategory */
        $targetCategory = $this->getTargetCategory($product);
        if (!$targetCategory) {
            return $proceed();
        }

        return $this->getNewBreadcrumbPath(
            $product,
            $targetCategory
        );
    }

    /**
     *
     * @param array $loadedProdCategories
     * @param array $allIds
     * @param string $by
     * @return null|\Magento\Catalog\Model\Category
     */
    protected function chooseTargetBySettings($loadedProdCategories, $allIds)
    {
        $targetCategory      = null;
        $level               = null;
        $breadcrumbsPriority = null;

        foreach ($loadedProdCategories as $category) {
            $categoryParentIds = explode(',', $category->getPathInStore());
            if (count($categoryParentIds)
                != count(array_intersect($categoryParentIds, $allIds))
            ) {
                continue;
            }

            $rootDefaultIds = $this->modelCategory->getRootAndDefaultIds();
            if (in_array($category->getId(), $rootDefaultIds)) {
                continue;
            }

            if ($level === null) {
                $level = $category->getLevel();
                $breadcrumbsPriority = $category->getBreadcrumbsPriority();
                $targetCategory = $category;
            } else {
                if ($this->config->isUseCategoryBreadcrumbsPriority()) {
                    if (!$this->isApproveByBreadcrumbsPriority(
                        $category,
                        $breadcrumbsPriority,
                        $level,
                        $targetCategory->getId()
                    )
                    ) {
                        continue;
                    }
                } else {
                    if (!$this->isApproveByDepth(
                        $category,
                        $level,
                        $targetCategory->getId()
                    )
                    ) {
                        continue;
                    }
                }

                $targetCategory = $category;
                $level = (int)$category->getLevel();
                $breadcrumbsPriority = (int)$category->getBreadcrumbsPriority();
            }
        }

        return $targetCategory;
    }

    /**
     *
     * @param \Magento\Catalog\Model\Product $product
     * @return null|\Magento\Catalog\Model\Category
     */
    protected function getTargetCategory($product)
    {
        /**
         * @see \Ulmod\AdvancedBreadcrumbs\Plugin\ExtendCategoryCollection
         * @var \Magento\Catalog\Model\ResourceModel\Category\Collection $collection
         */
        $collection = $product->getCategoryCollection()->setOrder(
            'level',
            DataCollection::SORT_ORDER_ASC
        );

        /**
         * @var \Magento\Catalog\Model\Category $targetCategory
         */
        $targetCategory = null;

        $loadedProdCategories = [];
        $disabledProdCatIds = [];
        $parentCatIds = [];
        $productCats = $collection->getItems();
        
        foreach ($collection->getItems() as $category) {
            if (!$category->getIsActive()) {
                $disabledProdCatIds[] = $category->getId();
                continue;
            }

            if (in_array($category->getId(), $disabledProdCatIds)) {
                $disabledProdCatIds[] = $category->getId();
                continue;
            }

            if ($this->config->isShortMode()) {
                $parentId = $category->getParentId();
                $rootDefaultIds = $this->modelCategory
                    ->getRootAndDefaultIds();
                if (!in_array($parentId, $rootDefaultIds)
                    && !empty($productCats[$parentId])
                ) {
                    continue;
                }
            }

            $loadedProdCategories[$category->getId()] = $category;
            $ids = explode(',', $category->getPathInStore());
            $parentCatIds = array_merge($parentCatIds, $ids);
        }

        if (!$loadedProdCategories) {
            return null;
        }

        $parentCatIds = array_filter($parentCatIds);
        $parentCatIds = array_unique($parentCatIds);

        $loadedProdCategoryIds = array_keys($loadedProdCategories);
        $parentCatIdsForLoad = array_diff($parentCatIds, $loadedProdCategoryIds);
        $loadedParentCats = $this->getCategoryCollection($parentCatIdsForLoad)->getItems();

        $allIds = array_merge($loadedProdCategoryIds, array_keys($loadedParentCats));
        $targetCategory = $this->chooseTargetBySettings(
            $loadedProdCategories,
            $allIds
        );
        
        $this->filteredCategories = $loadedProdCategories + $loadedParentCats;

        return $targetCategory;
    }

    /**
     *
     * @param \Magento\Catalog\Model\Category $category
     * @param int $breadcrumbsPriority
     * @param int $level
     * @param int $currentId
     * @return bool
     */
    protected function isApproveByBreadcrumbsPriority(
        $category,
        $breadcrumbsPriority,
        $level,
        $currentId
    ) {
    
        if ((int)$category->getBreadcrumbsPriority()
            > $breadcrumbsPriority
        ) {
            return true;
        } elseif ((int)$category->getBreadcrumbsPriority()
            == $breadcrumbsPriority
        ) {
            return $this->isApproveByDepth(
                $category,
                $level,
                $currentId
            );
        }

        return false;
    }

    /**
     *
     * @param \Magento\Catalog\Model\Product $product
     * @param \Magento\Catalog\Model\Category $category
     * @return array|string
     */
    protected function getNewBreadcrumbPath($product, $category)
    {
        $categories = $this->filteredCategories;
        
        $path = [];
        $pathInStore = $category->getPathInStore();
        $pathIds = array_reverse(explode(',', $pathInStore));
        foreach ($pathIds as $categoryId) {
            if (isset($categories[$categoryId])
                && $categories[$categoryId]->getName()
            ) {
                $path['category' . $categoryId] = [
                    'label' => $categories[$categoryId]->getName(),
                    'link' => $categories[$categoryId]->getUrl()
                ];
            }
        }

        $path['product'] = [
            'label' => $product->getName()
        ];

        $this->categoryPath = $path;
        
        return $this->categoryPath;
    }

    /**
     *
     * @param \Magento\Catalog\Model\Category $category
     * @param int $level
     * @param int $currentId
     * @return bool
     */
    protected function isApproveByDepth(
        $category,
        $level,
        $currentId
    ) {
        $httpReferer = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : null;
        if ($httpReferer) {
            return false;
        }
        if ($this->config->isLongMode()
            && (int)$category->getLevel() > $level
        ) {
            return true;
        } elseif ($this->config->isShortMode()
            && (int)$category->getLevel() < $level
        ) {
            return true;
        } elseif (!$this->config->isDefaultMode()
            && (int)$category->getLevel() == $level
        ) {
            if ($category->getId() < $currentId) {
                return true;
            }
        }

        return false;
    }
    
    /**
     *
     * @param array $categoryIds
     * @return \Magento\Catalog\Model\ResourceModel\Category\Collection
     */
    protected function getCategoryCollection($categoryIds)
    {
        /** @var \Magento\Catalog\Model\ResourceModel\Category\Collection $catCollection */
        $catCollection = $this->categoryCollectionFactory->create();
        $catCollection->setStore(
            $this->storeManager->getStore()
                ->getId()
        )
        ->addNameToResult()
        ->addAttributeToSelect(
            'url_key'
        )
        ->addIdFilter(
            $categoryIds
        )
        ->addIsActiveFilter();
        
        $catBreadcrumbsPriority = $this->config
            ->isUseCategoryBreadcrumbsPriority();
        if ($catBreadcrumbsPriority) {
            $catCollection->addAttributeToSelect(
                Config::BREADCRUMBS_PRIORITY_CODE,
                'left'
            );
        }

        return $catCollection;
    }
}
