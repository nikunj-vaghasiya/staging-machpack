<?php
/**
 * Copyright © 2015 Digital. All rights reserved.
 */

namespace Digital\Faq\Model;

use Digital\Faq\Model\ResourceModel\Category  as CategoryResourceModelModel;

/**
 * Category Model
 *
 * @method \Digital\Faq\Model\ResourceModel\Page _getResourceModel()
 * @method \Digital\Faq\Model\ResourceModel\Page getResourceModel()
 */
class Category extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(CategoryResourceModelModel::class);
    }
}
