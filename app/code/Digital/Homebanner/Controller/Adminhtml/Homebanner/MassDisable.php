<?php

namespace Digital\Homebanner\Controller\Adminhtml\Homebanner;

use Digital\Homebanner\Model\Homebanner;
use Digital\Homebanner\Model\ResourceModel\Homebanner\CollectionFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Ui\Component\MassAction\Filter;

class MassDisable extends \Magento\Backend\App\Action
{
    protected $filter;
    protected $collectionFactory;
    protected $homebannermodel;

    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        Homebanner $homebannermodel
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->homebannermodel = $homebannermodel;
        parent::__construct($context);
    }

    public function execute()
    {
        $jobData = $this->collectionFactory->create();

        foreach ($jobData as $value) {
            $templateId[] = $value['banner_id'];
        }
        $parameterData = $this->getRequest()->getParams('banner_id');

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
        $collection->addFieldToFilter('banner_id', ['in' => $parameterData]);
        $inactivated = 0;
        $model = [];
        foreach ($collection as $item) {
            $this->updateById($item->getBannerId());
            $inactivated++;
        }
        $this->messageManager->addSuccess(__('A total of %1 Records have been disabled.', $inactivated));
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
        $item = $this->homebannermodel->load($id);
        $item->setStatus(0);
        $item->save();
        return $this;
    }
}
