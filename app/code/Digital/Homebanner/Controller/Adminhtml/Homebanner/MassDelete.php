<?php
namespace Digital\Homebanner\Controller\Adminhtml\Homebanner;

use Digital\Homebanner\Model\HomebannerFactory;
use Digital\Homebanner\Model\ResourceModel\Homebanner\CollectionFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Ui\Component\MassAction\Filter;

class MassDelete extends \Magento\Backend\App\Action
{
    protected $filter;
    protected $collectionFactory;
    protected $homebannerFactory;

    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        HomebannerFactory $homebannerFactory
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->homebannerFactory = $homebannerFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $banner_data = $this->collectionFactory->create();
        foreach ($banner_data as $value) {
            $templateId[] = $value['banner_id'];
        }
        $parameterData = $this->getRequest()->getParams('banner_id');
        $selectedAppsid = $this->getRequest()->getParams('banner_id');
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
        $collection->addFieldToFilter('banner_id', ['in' => $selectedAppsid]);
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
        $item = $this->homebannerFactory->create();
        $item->load($id);
        $item->delete();
    }
}
