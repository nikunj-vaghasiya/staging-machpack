<?php
namespace Digital\Homebanner\Controller\Adminhtml\Homebanner;

use Magento\Backend\App\Action;

class Delete extends Action
{
    protected $bannermodel;

    public function __construct(
        Action\Context $context,
        \Digital\Homebanner\Model\HomebannerFactory $bannermodel
    ) {
        parent::__construct($context);
        $this->bannermodel = $bannermodel;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('banner_id');
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($id) {
            try {
                $model = $this->bannermodel->create();
                $model->load($id);
                $model->delete();
                $this->messageManager->addSuccess(__('The Banner is successfully deleted'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['banner_id' => $id]);
            }
        }
        $this->messageManager->addError(__('The Banner does not exist'));
        return $resultRedirect->setPath('*/*/');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Digital_Homebanner::homebanner_delete');
    }
}
