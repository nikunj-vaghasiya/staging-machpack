<?php
namespace Digital\Faq\Controller\Adminhtml\Category;

class Save extends \Digital\Faq\Controller\Adminhtml\Category
{
    public function execute()
    {
        if ($this->getRequest()->getPostValue()) {
            try {
                $model = $this->_objectManager->create(\Digital\Faq\Model\Category::class);
                $data = $this->getRequest()->getPostValue();
                $inputFilter = new \Magento\Framework\Filter\FilterInput(
                    [],
                    [],
                    $data
                );
                $data = $inputFilter->getUnescaped();
                $id = $this->getRequest()->getParam('category_id');
                if ($id) {
                    $model->load($id);
                    if ($id != $model->getId()) {
                        throw new \Magento\Framework\Exception\LocalizedException(__('The wrong item is specified.'));
                    }
                }
                $model->setData($data);
                $session = $this->_objectManager->get(\Magento\Backend\Model\Session::class);
                $session->setPageData($model->getData());
                $model->save();
                $this->messageManager->addSuccess(__('You saved the item.'));
                $session->setPageData(false);
                if ($this->getRequest()->getParam('back')) {
                    $this->_redirect('faq/*/edit', ['category_id' => $model->getId()]);
                    return;
                }
                $this->_redirect('faq/*/');
                return;
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addError($e->getMessage());
                $id = (int) $this->getRequest()->getParam('category_id');
                if (!empty($id)) {
                    $this->_redirect('faq/*/edit', ['category_id' => $id]);
                } else {
                    $this->_redirect('faq/*/new');
                }
                return;
            } catch (\Exception $e) {
                $this->messageManager->addError(
                    __('Something went wrong while saving the item data. Please review the error log.')
                );
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($data);
                $this->_redirect('faq/*/edit', ['category_id' => $this->getRequest()->getParam('category_id')]);
                return;
            }
        }
        $this->_redirect('faq/*/');
    }
}
