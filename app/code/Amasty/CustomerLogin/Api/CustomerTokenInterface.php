<?php
/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Login as Customer for Magento 2
 */

namespace Amasty\CustomerLogin\Api;

interface CustomerTokenInterface
{
    /**
     * Create access token for admin given the customer credentials.
     *
     * @param int $customerId
     *
     * @return string
     */
    public function createCustomerToken($customerId);
}
