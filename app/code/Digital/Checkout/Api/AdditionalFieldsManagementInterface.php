<?php

namespace Digital\Checkout\Api;

interface AdditionalFieldsManagementInterface
{
    /**
     * @param int $cartId
     * @param \Digital\Checkout\Api\Data\AdditionalFieldsInterface $fields
     *
     * @return bool
     */
    public function save($cartId, $fields);

    /**
     * @param int $quoteId
     *
     * @return \Digital\Checkout\Api\Data\AdditionalFieldsInterface|\Digital\Checkout\Model\AdditionalFields
     */
    public function getByQuoteId($quoteId);
}
