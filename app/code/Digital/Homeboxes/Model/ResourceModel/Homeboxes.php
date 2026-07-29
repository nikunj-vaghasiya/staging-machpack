<?php

namespace Digital\Homeboxes\Model\ResourceModel;

/**
 * Homeboxes Resource Model
 */
class Homeboxes extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_homeboxes', 'homeboxes_id');
    }
}
