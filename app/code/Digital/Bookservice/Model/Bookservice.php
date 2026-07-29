<?php

namespace Digital\Bookservice\Model;

use Digital\Bookservice\Model\ResourceModel\Bookservice  as BookserviceResourceModel;

/**
 * Bookservice Model
 *
 * @method \Digital\Bookservice\Model\Resource\Page _getResource()
 * @method \Digital\Bookservice\Model\Resource\Page getResource()
 */
class Bookservice extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(BookserviceResourceModel::class);
    }
}
