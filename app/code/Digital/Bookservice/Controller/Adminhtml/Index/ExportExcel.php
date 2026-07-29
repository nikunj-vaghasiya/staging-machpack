<?php

namespace Digital\Bookservice\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\App\Filesystem\DirectoryList;

class ExportExcel extends \Magento\Backend\App\Action
{
    protected $_fileFactory;

    public function execute()
    {
        $this->_view->loadLayout(false);
        $fileName = 'bookservice.xml';
        /*@codingStandardsIgnoreStart*/
        $exportBlock = $this->_view->getLayout()->createBlock(\Digital\Bookservice\Block\Adminhtml\Bookservice\Export::class);
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $this->_fileFactory = $objectManager->create(\Magento\Framework\App\Response\Http\FileFactory::class);
        /*@codingStandardsIgnoreEnd*/
        return $this->_fileFactory->create(
            $fileName,
            $exportBlock->getExcelFile(),
            DirectoryList::VAR_DIR
        );
    }
}
