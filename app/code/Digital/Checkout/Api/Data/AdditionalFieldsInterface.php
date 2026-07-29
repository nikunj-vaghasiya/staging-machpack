<?php

namespace Digital\Checkout\Api\Data;

interface AdditionalFieldsInterface
{
    /**
     * Constants defined for keys of data array
     */
    public const IS_SUBSCRIBE = 'is_subscribe';

    /**
     * @return bool|int|null
     */
    public function getSubscribe();

    /**
     * @param bool|int|null $isSubscribe
     *
     * @return \Digital\Checkout\Api\Data\AdditionalFieldsInterface
     */
    public function setSubscribe($isSubscribe);
}
