<?php

namespace Digital\Homeboxes\Controller\Adminhtml\Index;

use Digital\Homeboxes\Model\Homeboxes;
use Digital\Homeboxes\Model\ResourceModel\Homeboxes\CollectionFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Ui\Component\MassAction\Filter;

class MassEnable extends \Magento\Backend\App\Action
{
    protected $filter;
    protected $collectionFactory;
    protected $homeboxesmodel;

    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        Homeboxes $homeboxesmodel
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->homeboxesmodel = $homeboxesmodel;
        parent::__construct($context);
    }

    public function execute()
    {
        $jobData = $this->collectionFactory->create();

        foreach ($jobData as $value) {
            $templateId[] = $value['homeboxes_id'];
        }
        $parameterData = $this->getRequest()->getParams('homeboxes_id');

        if (array_key_exists("selected", $parameterData)) {
            $parameterData = $parameterData['selected'];
        }
        if (array_key_exists("excluded", $parameterData)) {
            if ($parameterData['excluded'] == 'false') {
                $parameterData = $templateId;
            } else {
                $parameterData = array_diff($templateId, $parameterData['excluded']);
            }
        }
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('homeboxes_id', ['in' => $parameterData]);
        $activated = 0;
        $model = [];
        foreach ($collection as $item) {
            $this->updateById($item->getHomeboxesId());
            $activated++;
        }
        $this->messageManager->addSuccess(__('A total of %1 Records have been enabled.', $activated));
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        return $resultRedirect->setPath('*/*/');
    }

    /**
     * [deleteById description]
     *
     * @param  [type] $id [description]
     * @return [type]     [description]
     */
    public function updateById($id)
    {
        $item = $this->homeboxesmodel->load($id);
        $item->setStatus(1);
        $item->save();
        return $this;
    }
}
