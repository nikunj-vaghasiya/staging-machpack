<?php

/**
 * Bookservice Resource Collection
 */
namespace Digital\Bookservice\Model\ResourceModel\Bookservice;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    /**
     * Resource initialization
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Digital\Bookservice\Model\Bookservice::class,
            \Digital\Bookservice\Model\ResourceModel\Bookservice::class
        );
    }
}
