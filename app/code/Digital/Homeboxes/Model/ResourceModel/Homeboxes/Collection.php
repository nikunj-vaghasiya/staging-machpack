<?php

/**
 * Homeboxes Resource Collection
 */
namespace Digital\Homeboxes\Model\ResourceModel\Homeboxes;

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
            \Digital\Homeboxes\Model\Homeboxes::class,
            \Digital\Homeboxes\Model\ResourceModel\Homeboxes::class
        );
    }
}
