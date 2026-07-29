<?php

/**
 * Service Resource Collection
 */
namespace Digital\Service\Model\ResourceModel\Service;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    /**
     * Resource initialization
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Digital\Service\Model\Service::class,
            \Digital\Service\Model\ResourceModel\Service::class);
    }
}
