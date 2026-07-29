<?php
namespace Digital\Logcleaner\Cron;

use \Psr\Log\LoggerInterface;

class Logcleaner
{

    /**
     * @var Logger
     */
    protected $logger;

    /**
     * @param LoggerInterface $logger
     * @param \Magento\Framework\Stdlib\DateTime\DateTime $dateTime
     * @param \Digital\Logcleaner\Helper\Data $logCleanerHelper
     * @param \Magento\Framework\App\ResourceConnection $connection
     */
    public function __construct(
        LoggerInterface $logger,
        \Magento\Framework\Stdlib\DateTime\DateTime $dateTime,
        \Digital\Logcleaner\Helper\Data $logCleanerHelper,
        \Magento\Framework\App\ResourceConnection $connection
    ) {
        $this->logger = $logger;
        $this->dateTime = $dateTime;
        $this->connection = $connection;
        $this->logCleanerHelper = $logCleanerHelper;
    }

    /**
     * Cleanup the logs tables.
     *
     * @return void
     */

    public function execute()
    {
        $connection = $this->connection->getConnection();
        $tablesToTurncate = [
            'report_event',
            'report_viewed_product_index',
            'report_compared_product_index',
            'customer_visitor',
        ];

        foreach ($tablesToTurncate as $_key => $value) {
            $tableName = $this->connection->getTableName($value);
            $dateTimeField = 'logged_at';
            if ($tableName == 'report_event') {
                $dateTimeField = 'logged_at';
            } elseif ($tableName == 'report_viewed_product_index' || $tableName == 'report_compared_product_index') {
                $dateTimeField = 'added_at';
            } elseif ($tableName == 'customer_visitor') {
                $dateTimeField = 'last_visit_at';
            }

            /*@codingStandardsIgnoreStart*/
            $selectSql = 'SELECT * FROM ' . $tableName . ' WHERE ' . '`' . $dateTimeField . '`' . ' < ' . "'" . $this->dateTime->gmtDate() . "'" . ' - ' . ' interval ' . $this->logCleanerHelper->getCleanupDaysFreq() . ' DAY ';
            $sql = 'DELETE FROM ' . $tableName . ' WHERE ' . '`' . $dateTimeField . '`' . ' < ' . "'" . $this->dateTime->gmtDate() . "'" . ' - ' . ' interval ' . $this->logCleanerHelper->getCleanupDaysFreq() . ' DAY ';
            /*@codingStandardsIgnoreEnd*/

            try {
                $getCleanupDaysFreq = $this->logCleanerHelper->getCleanupDaysFreq();
                if ($getCleanupDaysFreq == \Digital\Logcleaner\Model\Days::REMOVE_ALL) {
                    /*@codingStandardsIgnoreStart*/
                    $truncatesql = 'TRUNCATE TABLE' . $tableName;
                    echo 'Records deleted from ' . $tableName;
                    error_log('[' . $this->dateTime->gmtDate() . ']' . ' Records deleted from ' . $tableName . ' table' . "\n", 3, $this->logCleanerHelper->getRootDirPath() . '/var/log/db_cleanup.log');
                    $connection->query($truncatesql);

                } else {
                    if (count($connection->query($selectSql)->fetchAll()) > 0) {
                        $connection->query($sql);
                        echo 'Records deleted from ' . $tableName . ' table, and now Table have last ' . $this->logCleanerHelper->getCleanupDaysFreq() . ' Days records in table';
                        echo "<br/>";
                        error_log('[' . $this->dateTime->gmtDate() . ']' . ' Records deleted from ' . $tableName . ' table, and now Table have last ' . $this->logCleanerHelper->getCleanupDaysFreq() . ' Days records in table' . "\n", 3, $this->logCleanerHelper->getRootDirPath() . '/var/log/db_cleanup.log');
                    } else {
                        echo 'Table data is upto date: ' . $tableName;
                        echo "<br/>";
                        error_log('[' . $this->dateTime->gmtDate() . ']' . ' Table data is upto date: ' . $tableName . "\n", 3, $this->logCleanerHelper->getRootDirPath() . '/var/log/db_cleanup.log');
                    }

                }
            } catch (\Exception $e) {
                $this->logger->critical($e);
                error_log('[' . $this->dateTime->gmtDate() . ']' . print_r($e->getMessage(), true) . "\n", 3, $this->logCleanerHelper->getRootDirPath() . '/var/log/db_cleanup_error.log');
                /*@codingStandardsIgnoreEnd*/
            }
        }
        return $this;
    }
}
