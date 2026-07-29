<?php

namespace Digital\Contactus\Model;

use Digital\Contactus\Model\ResourceModel\Contactus  as ContactusResourceModel;

/**
 * Contactus Model
 *
 * @method \Digital\Contactus\Model\Resource\Page _getResource()
 * @method \Digital\Contactus\Model\Resource\Page getResource()
 */
class Contactus extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(ContactusResourceModel::class);
    }
}
