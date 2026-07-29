<?php

namespace Digital\Homeboxes\Model;

/**
 * Homeboxes Model
 *
 * @method \Digital\Homeboxes\Model\Resource\Page _getResource()
 * @method \Digital\Homeboxes\Model\Resource\Page getResource()
 */
class Homeboxes extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Digital\Homeboxes\Model\ResourceModel\Homeboxes::class);
    }
}
