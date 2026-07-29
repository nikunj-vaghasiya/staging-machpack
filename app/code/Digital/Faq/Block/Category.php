<?php

namespace Digital\Faq\Block;

use Magento\Framework\View\Element\Template;

class Category extends Template
{
    protected $_resource;

    /**
     *
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Digital\Faq\Model\Category $category
     * @param \Magento\Framework\App\ResourceConnection $resource
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Digital\Faq\Model\Category $category,
        \Magento\Framework\App\ResourceConnection $resource,
        array $data = []
    ) {
        $this->_category = $category;
        $this->_resource = $resource;

        parent::__construct(
            $context,
            $data
        );
    }

    public function _getCategoryCollection()
    {
        $categoriesArray = $this->_category->getCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('status', 1)
            ->setOrder('main_table.rank', 'ASC')
            ->load()
            ->toArray();

        $categories = ["" => "---Select Category---"];

        if (count($categoriesArray) > 0) {
            foreach ($categoriesArray["items"] as $category) {
                $categories[$category['category_id']] = $category['title'];
            }
        }
        return $categories;
    }

    public function getLoadedFaqCategoryCollection()
    {
        return $this->_getCategoryCollection();
    }
}
