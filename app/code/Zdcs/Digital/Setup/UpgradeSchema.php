<?php
namespace Zdcs\Digital\Setup;

use Magento\Framework\Setup\UpgradeSchemaInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\DB\Ddl\Table;

class UpgradeSchema implements UpgradeSchemaInterface
{
    public function upgrade(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;
        $installer->startSetup();
        if (version_compare($context->getVersion(), '1.0.2', '<')) {
            $installer->getConnection()->addColumn(
                $installer->getTable('cms_page'),
                'cms_custom_canonical',
                [
                    'type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                    'length' => 255,
                    'nullable' => true,
                    'comment' => 'Cms Custom Canonical'
                ]
            );
        }
        if (version_compare($context->getVersion(), '1.0.2', '<')) {
            $this->addBulkyItemColumnInItemTable($setup);
        }
        $installer->endSetup();
    }
 
    public function addBulkyItemColumnInItemTable(SchemaSetupInterface $setup)
    {
        $setup->getConnection()->addColumn(
            $setup->getTable('quote_item'),
            'bulky_item',
            [
                'type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                'length' => null,
                'comment' =>'Bulky Item'
            ]
        );

        //Order table
        $setup->getConnection()->addColumn(
            $setup->getTable('sales_order_item'),
            'bulky_item',
            [
                'type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                'length' => null,
                'comment' =>'Bulky Item'
            ]
        );
    }
}
