<?php
namespace Digital\Homebanner\Model;

use Digital\Homebanner\Model\ResourceModel\Homebanner  as HomebannerResourceModel;

class Homebanner extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(HomebannerResourceModel::class);
    }
}
