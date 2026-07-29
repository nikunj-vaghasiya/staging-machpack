<?php
/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Login as Customer for Magento 2
 */

namespace Amasty\CustomerLogin\Model\ResourceModel;

use Amasty\CustomerLogin\Api\Data\LoggedInInterface;
use Amasty\CustomerLogin\Setup\Operation\CreateCustomerLoginLogTable;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class LoggedIn extends AbstractDb
{
    public const TABLE_NAME = 'amasty_customer_login_log';

    public function _construct()
    {
        $this->_init(self::TABLE_NAME, LoggedInInterface::LOGGEDIN_ID);
    }
}
