<?php

namespace Digital\Brochure\Model;

use Digital\Brochure\Model\ResourceModel\Brochure as BrochureResourceModel;

class Brochure extends \Magento\Framework\Model\AbstractModel
{

    public const CACHE_TAG = 'digital_brochure';

    protected function _construct()
    {
        $this->_init(BrochureResourceModel::class);
    }
}
