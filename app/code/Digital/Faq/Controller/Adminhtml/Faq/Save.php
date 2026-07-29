<?php

namespace Digital\Faq\Controller\Adminhtml\Faq;

class Save extends \Digital\Faq\Controller\Adminhtml\Faq
{
    public function execute()
    {
        if ($this->getRequest()->getPostValue()) {
            try {
                $model = $this->_objectManager->create(\Digital\Faq\Model\Faq::class);
                $data = $this->getRequest()->getPostValue();
                $inputFilter = new \Magento\Framework\Filter\FilterInput(
                    [],
                    [],
                    $data
                );
                $data = $inputFilter->getUnescaped();
                $id = $this->getRequest()->getParam('faq_id');
                if ($id) {
                    $model->load($id);
                    if ($id != $model->getId()) {
                        throw new \Magento\Framework\Exception\LocalizedException(__('The wrong item is specified.'));
                    }
                }
                if (isset($data['category_id']) && empty($data['category_id'])) {
                    throw new \Magento\Framework\Exception\LocalizedException(__('FAQ Category not selected.'));
                }
                if (isset($data['stores']) && is_array($data['stores'])) {
                    $data['stores'] = implode(",", $data['stores']);
                }
                $model->setData($data);
                $session = $this->_objectManager->get(\Magento\Backend\Model\Session::class);
                $session->setPageData($model->getData());
                $model->save();
                $this->messageManager->addSuccess(__('You saved the item.'));
                $session->setPageData(false);
                if ($this->getRequest()->getParam('back')) {
                    $this->_redirect('faq/*/edit', ['faq_id' => $model->getId()]);
                    return;
                }
                $this->_redirect('faq/*/');
                return;
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addError($e->getMessage());
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($data);
                $id = (int) $this->getRequest()->getParam('faq_id');
                if (!empty($id)) {
                    $this->_redirect('faq/*/edit', ['faq_id' => $id]);
                } else {
                    $this->_redirect('faq/*/new');
                }
                return;
            } catch (\Exception $e) {
                $this->messageManager->addError(
                    __('Something went wrong while saving the item data. Please review the error log.' .
                        $e->getMessage())
                );
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($data);
                $this->_redirect('faq/*/edit', ['faq_id' => $this->getRequest()->getParam('faq_id')]);
                return;
            }
        }
        $this->_redirect('faq/*/');
    }
}
