<?php
/**
 * Copyright © 2015 Digital. All rights reserved.
 */

namespace Digital\Faq\Model\ResourceModel\Category;

use Digital\Faq\Model\Category as CategoryModel;
use Digital\Faq\Model\ResourceModel\Category as CategoryResourceModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'category_id';
    /**
     * Resource initialization
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            CategoryModel::class,
            CategoryResourceModel::class
        );
    }
}
