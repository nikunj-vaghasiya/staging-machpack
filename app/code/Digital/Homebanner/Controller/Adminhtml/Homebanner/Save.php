<?php

namespace Digital\Homebanner\Controller\Adminhtml\Homebanner;

use Magento\Backend\App\Action;

class Save extends \Magento\Backend\App\Action
{
    /**
     * @param Action\Context $context
     */
    /* @codingStandardsIgnoreStart */
    public function __construct(Action\Context $context)
    {
        parent::__construct($context);
    }
    /* @codingStandardsIgnoreEnd */

    /**
     * Save action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($data) {
            $model = $this->_objectManager->create(\Digital\Homebanner\Model\Homebanner::class);
            $id = $this->getRequest()->getParam('banner_id');
            if ($id) {
                $model->load($id);
            }
            /* desktop image */
            if (isset($data['image'][0]['name']) && isset($data['image'][0]['tmp_name'])) {
                $data['image'] = $data['image'][0]['name'];
                $this->imageUploader = \Magento\Framework\App\ObjectManager::getInstance()
                    ->get(\Digital\Homebanner\ImageUpload::class);
                $this->imageUploader->moveFileFromTmp($data['image']);
            } elseif (isset($data['image'][0]['image']) && !isset($data['image'][0]['tmp_name'])) {
                $data['image'] = $data['image'][0]['image'];
            } elseif (isset($data['image'][0]['name']) && !isset($data['image'][0]['tmp_name'])) {
                $data['image'] = $data['image'][0]['name'];
            } else {
                $data['image'] = null;
            }
            /* desktop image */
            /* mobile image */
            if (isset($data['mobile_image'][0]['name']) && isset($data['mobile_image'][0]['tmp_name'])) {
                $data['mobile_image'] = $data['mobile_image'][0]['name'];
                $this->imageUploader = \Magento\Framework\App\ObjectManager::getInstance()
                    ->get(\Digital\Homebanner\Mupload::class);
                $this->imageUploader->moveFileFromTmp($data['mobile_image']);
            } elseif (isset($data['mobile_image'][0]['mobile_image']) && !isset($data['mobile_image'][0]['tmp_name'])) {
                $data['mobile_image'] = $data['mobile_image'][0]['mobile_image'];
            } elseif (isset($data['mobile_image'][0]['name']) && !isset($data['mobile_image'][0]['tmp_name'])) {
                $data['mobile_image'] = $data['mobile_image'][0]['name'];
            } else {
                $data['mobile_image'] = null;
            }
            /* mobile image */
            /* tablet image */
            if (isset($data['tablet_image'][0]['name']) && isset($data['tablet_image'][0]['tmp_name'])) {
                $data['tablet_image'] = $data['tablet_image'][0]['name'];
                $this->imageUploader = \Magento\Framework\App\ObjectManager::getInstance()
                    ->get(\Digital\Homebanner\Tupload::class);
                $this->imageUploader->moveFileFromTmp($data['tablet_image']);
            } elseif (isset($data['tablet_image'][0]['tablet_image']) && !isset($data['tablet_image'][0]['tmp_name'])) {
                $data['tablet_image'] = $data['tablet_image'][0]['tablet_image'];
            } elseif (isset($data['tablet_image'][0]['name']) && !isset($data['tablet_image'][0]['tmp_name'])) {
                $data['tablet_image'] = $data['tablet_image'][0]['name'];
            } else {
                $data['tablet_image'] = null;
            }
            /* tablet image */
            /*if (isset($data['stores']) && is_array($data['stores'])) {
            $data['stores'] = implode(",", $data['stores']);
            }*/
            $model->setData($data);
            try {
                if (!isset($data['image']) && !isset($data['mobile_image']) && !isset($data['tablet_image'])) {
                    /* @codingStandardsIgnoreStart */
                    throw new \Exception('Please upload at least image.');
                    /* @codingStandardsIgnoreEnd */
                }
                if (isset($data['image']) && $data['image'] === null
                    && isset($data['delete_image']) && $data['delete_image'] != true) {
                    /* @codingStandardsIgnoreStart */
                    throw new \Exception('Please add image.');
                    /* @codingStandardsIgnoreEnd */
                }
                $model->save();
                $this->messageManager->addSuccess(__('The Home Banner has been saved'));
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setFormData(false);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['banner_id' => $model->getId(), '_current' => true]);
                }
                return $resultRedirect->setPath('*/*/index');
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addError($e->getMessage());
            } catch (\RuntimeException $e) {
                $this->messageManager->addError($e->getMessage());
            } /* @codingStandardsIgnoreStart */ catch (\Exception $e) {
                $this->messageManager->addException($e, __('Something went wrong while saving the Homebanner. ') . $e->getMessage());
                /* @codingStandardsIgnoreEnd */
            }
            $this->_getSession()->setFormData($data);
            return $resultRedirect->setPath('*/*/index', ['banner_id' => $this->getRequest()->getParam('banner_id')]);
        }
        return $resultRedirect->setPath('*/*/');
    }
}
