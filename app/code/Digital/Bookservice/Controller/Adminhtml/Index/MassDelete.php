<?php
namespace Digital\Bookservice\Controller\Adminhtml\Index;

use Digital\Bookservice\Model\BookserviceFactory;
use Digital\Bookservice\Model\ResourceModel\Bookservice\CollectionFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Ui\Component\MassAction\Filter;

class MassDelete extends \Magento\Backend\App\Action
{
    protected $filter;
    protected $collectionFactory;
    protected $bookserviceFactory;

    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        BookserviceFactory $bookserviceFactory
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->bookserviceFactory = $bookserviceFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $banner_data = $this->collectionFactory->create();
        foreach ($banner_data as $value) {
            $templateId[] = $value['bookservice_id'];
        }
        $parameterData = $this->getRequest()->getParams('bookservice_id');
        $selectedAppsid = $this->getRequest()->getParams('bookservice_id');
        if (array_key_exists("selected", $parameterData)) {
            $selectedAppsid = $parameterData['selected'];
        }
        if (array_key_exists("excluded", $parameterData)) {
            if ($parameterData['excluded'] == 'false') {
                $selectedAppsid = $templateId;
            } else {
                $selectedAppsid = array_diff($templateId, $parameterData['excluded']);
            }
        }
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('bookservice_id', ['in' => $selectedAppsid]);
        $delete = 0;
        $model = [];
        foreach ($collection as $item) {
            $this->deleteById($item->getId());
            $delete++;
        }
        $this->messageManager->addSuccess(__('A total of %1 Records have been deleted.', $delete));
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        return $resultRedirect->setPath('*/*/');
    }

    public function deleteById($id)
    {
        $item = $this->bookserviceFactory->create();
        $item->load($id);
        $item->delete();
    }
}
