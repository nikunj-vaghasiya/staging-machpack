<?php
/**
 * Copyright © 2015 Digital. All rights reserved.
 */
namespace Digital\Faq\Model;

use Digital\Faq\Model\ResourceModel\Faq  as FaqResourceModelModel;

/**
 * Faq Model
 *
 * @method \Digital\Faq\Model\ResourceModel\Page _getResourceModel()
 * @method \Digital\Faq\Model\ResourceModel\Page getResourceModel()
 */
class Faq extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(FaqResourceModelModel::class);
    }
}
