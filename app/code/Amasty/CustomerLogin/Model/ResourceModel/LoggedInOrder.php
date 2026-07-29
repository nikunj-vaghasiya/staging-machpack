<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Login as Customer for Magento 2
 */

namespace Amasty\CustomerLogin\Model\ResourceModel;

use Amasty\CustomerLogin\Model\LoggedInOrder as LoggedInOrderModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class LoggedInOrder extends AbstractDb
{
    public const TABLE_NAME = 'amasty_customer_login_order';

    public function _construct()
    {
        $this->_init(self::TABLE_NAME, LoggedInOrderModel::ID);
    }
}
