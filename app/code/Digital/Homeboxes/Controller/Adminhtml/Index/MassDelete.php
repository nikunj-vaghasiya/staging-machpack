<?php
namespace Digital\Homeboxes\Controller\Adminhtml\Index;

use Digital\Homeboxes\Model\HomeboxesFactory;
use Digital\Homeboxes\Model\ResourceModel\Homeboxes\CollectionFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Ui\Component\MassAction\Filter;

class MassDelete extends \Magento\Backend\App\Action
{
    protected $filter;
    protected $collectionFactory;
    protected $homeboxesFactory;

    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        HomeboxesFactory $homeboxesFactory
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->homeboxesFactory = $homeboxesFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $lable_data = $this->collectionFactory->create();
        foreach ($lable_data as $value) {
            $templateId[] = $value['homeboxes_id'];
        }
        $parameterData = $this->getRequest()->getParams('homeboxes_id');
        $selectedAppsid = $this->getRequest()->getParams('homeboxes_id');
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
        $collection->addFieldToFilter('homeboxes_id', ['in' => $selectedAppsid]);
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
        $item = $this->homeboxesFactory->create();
        $item->load($id);
        $item->delete();
    }
}
