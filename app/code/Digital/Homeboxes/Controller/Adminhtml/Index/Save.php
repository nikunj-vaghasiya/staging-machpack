<?php

namespace Digital\Homeboxes\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;

class Save extends \Magento\Backend\App\Action
{

    /**
     * @var PostDataProcessor
     */
    protected $dataProcessor;
    /**
     * @param Action\Context $context
     * @param PostDataProcessor $dataProcessor
     */

    public function __construct(Action\Context $context, PostDataProcessor $dataProcessor)
    {
        $this->dataProcessor = $dataProcessor;
        parent::__construct($context);
    }
    /**
     * @inheritdoc
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Digital_Homeboxes::homeboxes');
    }

    /**
     * Save action
     *
     * @return void
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        /*echo '<pre>';
        print_r($data);
        exit;*/
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($data) {
            $data = $this->dataProcessor->filter($data);
            $model = $this->_objectManager->create(\Digital\Homeboxes\Model\Homeboxes::class);
            $id = $this->getRequest()->getParam('homeboxes_id');
            if ($id) {
                $model->load($id);
            }
            /* desktop image */
            if (isset($data['image'][0]['name']) && isset($data['image'][0]['tmp_name'])) {
                $data['image'] = $data['image'][0]['name'];
                $this->imageUploader = \Magento\Framework\App\ObjectManager::getInstance()
                    ->get(\Digital\Homeboxes\ImageUpload::class);
                $this->imageUploader->moveFileFromTmp($data['image']);
            } elseif (isset($data['image'][0]['image']) && !isset($data['image'][0]['tmp_name'])) {
                $data['image'] = $data['image'][0]['image'];
            } elseif (isset($data['image'][0]['name']) && !isset($data['image'][0]['tmp_name'])) {
                $data['image'] = $data['image'][0]['name'];
            } else {
                $data['image'] = null;
            }
            /* desktop image */
            /* preview image */
            if (isset($data['preview_image'][0]['name']) && isset($data['preview_image'][0]['tmp_name'])) {
                $data['preview_image'] = $data['preview_image'][0]['name'];
                $this->imageUploader = \Magento\Framework\App\ObjectManager::getInstance()
                    ->get(\Digital\Homeboxes\Pupload::class);
                $this->imageUploader->moveFileFromTmp($data['preview_image']);
            } elseif (isset($data['preview_image'][0]['preview_image'])
                && !isset($data['preview_image'][0]['tmp_name'])) {
                $data['preview_image'] = $data['preview_image'][0]['preview_image'];
            } elseif (isset($data['preview_image'][0]['name']) && !isset($data['preview_image'][0]['tmp_name'])) {
                $data['preview_image'] = $data['preview_image'][0]['name'];
            } else {
                $data['preview_image'] = null;
            }
            /* preview image */
            if (isset($data['stores']) && is_array($data['stores'])) {
                $data['stores'] = implode(",", $data['stores']);
            }
            $model->setData($data);
            /* save image data and remove from data array */

            try {
                if ($data['usage'] == 0 && !isset($data['image'])) {
                    /* @codingStandardsIgnoreStart */
                    throw new \Exception('Please add at least one image.');
                    /* @codingStandardsIgnoreEnd */
                }
                if (isset($data['image']) && $data['image'] === null
                    && isset($data['delete_image']) && $data['delete_image'] != true) {
                    /* @codingStandardsIgnoreStart */
                    throw new \Exception('Please add image.');
                    /* @codingStandardsIgnoreEnd */
                }
                $model->save();
                $this->messageManager->addSuccess(__('The Home Boxes has been saved.'));
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setFormData(false);
                if ($this->getRequest()->getParam('back')) {
                    $this->_redirect('*/*/edit', ['homeboxes_id' => $model->getId(), '_current' => true]);
                    return;
                }
                $this->_redirect('*/*/index');
                return;
            } catch (\Magento\Framework\Model\Exception $e) {
                $this->messageManager->addError($e->getMessage());
            } catch (\RuntimeException $e) {
                $this->messageManager->addError($e->getMessage());
            } /* @codingStandardsIgnoreStart */ catch (\Exception $e) {
                $this->messageManager->addException($e, __('Something went wrong while saving the Homeboxes. ') . $e->getMessage());
                /* @codingStandardsIgnoreEnd */
            }
            $this->_getSession()->setFormData($data);
            $this->_redirect('*/*/index', ['homeboxes_id' => $this->getRequest()->getParam('homeboxes_id')]);
            return;
        }
        $this->_redirect('*/*/');
    }
}
