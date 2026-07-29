<?php
namespace Digital\Config\Setup;

use Magento\Directory\Model\Region;
use Magento\Directory\Model\RegionFactory;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\UpgradeDataInterface;
use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;

class UpgradeData implements UpgradeDataInterface
{
    private $_regionFactory;
    private $eavSetupFactory;

    public function __construct(RegionFactory $regionFactory, EavSetupFactory $eavSetupFactory)
    {
        $this->_regionFactory = $regionFactory;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    public function upgrade(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        $setup->startSetup();
        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);
        if (version_compare($context->getVersion(), '1.0.1', '<')) {
                $setup->getConnection()->addColumn(
                    $setup->getTable('cms_page'),
                    'show_banner',
                    [
                    'type' => \Magento\Framework\DB\Ddl\Table::TYPE_SMALLINT,
                    10,
                    'nullable' => false,
                    'default' => '0',
                    'comment' => 'Show Banner'
                    ]
                );
        }
    }
}
