<?php

namespace Zdcs\Digital\Block\Category\View;

use Magento\Framework\View\Element\Template\Context;

class CategoryList extends \Magento\Framework\View\Element\Template
{
    public const CATEGORY_LIMIT = 'digitalconfig/main_category/category_list_limit';
    public const CATEGORY_PAGINATION = 'digitalconfig/main_category/grid_per_page';

    private $registry;
    protected $_category;

    public function __construct(
        Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Catalog\Model\Category $category,
        \Magento\Framework\App\Request\Http $request,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        array $data = []
    ) {
        $this->registry = $registry;
        $this->_category = $category;
        $this->_storeManager = $storeManager;
        parent::__construct($context, $data);
    }

    protected function _prepareLayout()
    {
        parent::_prepareLayout();
        if ($this->getCurrentCategoryChild()) {
            $catgoryPerPge = $this->getCategoryPaginationValue();
            $limits = [];
            if ($catgoryPerPge) {
                $availableLimit = explode(',', $catgoryPerPge);
                if (count($availableLimit)) {
                    foreach ($availableLimit as $value) {
                        $limits[$value] = $value;
                    }
                }
            }
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'category.list.pager'
            )
                ->setAvailableLimit($limits)
                ->setShowPerPage(true)
                ->setCollection($this->getCurrentCategoryChild());

            $pager->setData('show_amounts', false);
            $pager->setData('use_container', false);
            $pager->setShowPerPage(false);
            $pager->setFrameLength(2);
            $this->setChild('pager', $pager);
            $this->getCurrentCategoryChild()->load();
        }

        return $this;
    }

    public function getPagerHtml()
    {
        return $this->getChildHtml('pager');
    }

    /* Get Current Category */
    public function getCurrentCategory()
    {
        return $this->registry->registry('current_category');
    }
    /*Get Current Category*/

    public function getCategoryPaginationValue()
    {
        return $this->_scopeConfig->getValue(
            self::CATEGORY_PAGINATION,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    public function getCategoryLimit()
    {
        return $this->_scopeConfig->getValue(self::CATEGORY_LIMIT, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    /*Get Current of Child Category*/
    public function getCurrentCategoryChild()
    {
        $collection = $this->getCurrentCategory()->getCollection()
            ->addIdFilter($this->getCurrentCategory()->getChildren())
            ->addNameToResult();
        return $collection;
        /*echo '<pre>';
    print_r($collection->getData());
    exit;*/
    }
    /*Get Current of Child Category*/

    /*Get Category*/
    public function getCategory($subCatId)
    {
        return $this->_category->load($subCatId);
    }
    /*Get Category*/
}
