<?php

namespace Digital\Brochure\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;

class Delete extends Action
{
    protected $bannermodel;

    public function __construct(
        Action\Context $context,
        \Digital\Brochure\Model\BrochureFactory $bannermodel
    ) {
        parent::__construct($context);
        $this->bannermodel = $bannermodel;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('brochure_id');
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($id) {
            try {
                $model = $this->bannermodel->create();
                $model->load($id);
                $model->delete();
                $this->messageManager->addSuccess(__('The Brochure is successfully deleted'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['brochure_id' => $id]);
            }
        }
        $this->messageManager->addError(__('The Brochure does not exist'));
        return $resultRedirect->setPath('*/*/');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Digital_Brochure::brochure_delete');
    }
}
