<?php

namespace Digital\Service\Model;

/**
 * Service Model
 *
 * @method \Digital\Service\Model\Resource\Page _getResource()
 * @method \Digital\Service\Model\Resource\Page getResource()
 */
class Service extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Digital\Service\Model\ResourceModel\Service::class);
    }
}
