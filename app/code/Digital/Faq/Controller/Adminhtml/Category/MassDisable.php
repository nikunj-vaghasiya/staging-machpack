<?php

namespace Digital\Faq\Controller\Adminhtml\Category;

use Digital\Faq\Model\Category;
use Digital\Faq\Model\ResourceModel\Category\CollectionFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Ui\Component\MassAction\Filter;

class MassDisable extends \Magento\Backend\App\Action
{
    protected $filter;
    protected $collectionFactory;
    protected $faqcategorymodel;

    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        Category $faqcategorymodel
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->faqcategorymodel = $faqcategorymodel;
        parent::__construct($context);
    }

    public function execute()
    {
        $jobData = $this->collectionFactory->create();

        foreach ($jobData as $value) {
            $templateId[] = $value['category_id'];
        }
        $parameterData = $this->getRequest()->getParams('category_id');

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
        $collection->addFieldToFilter('category_id', ['in' => $parameterData]);
        $inactivated = 0;
        $model = [];
        foreach ($collection as $item) {
            $this->updateById($item->getCategoryId());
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
        $item = $this->faqcategorymodel->load($id);
        $item->setStatus(0);
        $item->save();
        return $this;
    }
}
