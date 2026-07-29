<?php

namespace Digital\Bookservice\Model\ResourceModel;

/**
 * Bookservice Resource Model
 */
class Bookservice extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_bookservice', 'bookservice_id');
    }
}
