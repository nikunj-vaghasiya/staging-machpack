<?php

namespace Digital\Checkout\Model;

use Digital\Checkout\Api\Data\AdditionalFieldsInterface;

class AdditionalFields extends \Magento\Framework\DataObject implements AdditionalFieldsInterface
{
    /**
     * @inheritdoc
     */
    public function getSubscribe()
    {
        return $this->_getData(AdditionalFieldsInterface::IS_SUBSCRIBE);
    }

    /**
     * @inheritdoc
     */
    public function setSubscribe($isSubscribe)
    {
        $this->setData(AdditionalFieldsInterface::IS_SUBSCRIBE, $isSubscribe);

        return $this;
    }
}
