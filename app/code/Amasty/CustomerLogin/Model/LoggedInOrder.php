<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Login as Customer for Magento 2
 */

namespace Amasty\CustomerLogin\Model;

use Magento\Framework\Model\AbstractModel;

class LoggedInOrder extends AbstractModel
{
    public const ID = 'id';
    public const ORDER_ID = 'order_id';
    public const ADMIN_ID = 'admin_id';

    public function _construct()
    {
        $this->_init(ResourceModel\LoggedInOrder::class);
    }
}
