<?php

namespace Digital\Brochure\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Brochure extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('digital_brochure', 'brochure_id');
    }
}
