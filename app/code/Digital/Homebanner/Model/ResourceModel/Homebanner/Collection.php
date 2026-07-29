<?php

namespace Digital\Homebanner\Model\ResourceModel\Homebanner;

use Digital\Homebanner\Model\Homebanner as HomebannerModel;
use Digital\Homebanner\Model\ResourceModel\Homebanner as HomebannerResourceModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            HomebannerModel::class,
            HomebannerResourceModel::class
        );
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }
}
