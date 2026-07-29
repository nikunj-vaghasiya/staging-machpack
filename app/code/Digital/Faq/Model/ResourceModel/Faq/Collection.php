<?php
/**
 * Copyright © 2015 Digital. All rights reserved.
 */

namespace Digital\Faq\Model\ResourceModel\Faq;

use Digital\Faq\Model\Faq as FaqModel;
use Digital\Faq\Model\ResourceModel\Faq as FaqResourceModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'faq_id';
    /**
     * Resource initialization
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            FaqModel::class,
            FaqResourceModel::class
        );
    }
}
