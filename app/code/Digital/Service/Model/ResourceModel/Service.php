<?php

namespace Digital\Service\Model\ResourceModel;

/**
 * Service Resource Model
 */
class Service extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_service', 'service_id');
    }
}
