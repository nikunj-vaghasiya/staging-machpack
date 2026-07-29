<?php

namespace Digital\Brochure\Model\ResourceModel\Brochure;

use Digital\Brochure\Model\Brochure as BannerModel;
use Digital\Brochure\Model\ResourceModel\Brochure as BannerResourceModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'brochure_id';
    protected function _construct()
    {
        $this->_init(
            BannerModel::class,
            BannerResourceModel::class
        );
    }
}
