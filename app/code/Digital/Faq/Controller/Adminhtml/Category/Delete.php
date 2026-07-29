<?php
/**
 * Copyright © 2015 Digital. All rights reserved.
 */

namespace Digital\Faq\Controller\Adminhtml\Category;

class Delete extends \Digital\Faq\Controller\Adminhtml\Category
{

    public function execute()
    {
        $id = $this->getRequest()->getParam('category_id');
        if ($id) {
            try {
                $model = $this->_objectManager->create(\Digital\Faq\Model\Category::class);
                $model->load($id);
                $model->delete();
                $this->messageManager->addSuccess(__('You deleted the item.'));
                $this->_redirect('faq/*/');
                return;
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addError($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addError(
                    __('We can\'t delete item right now. Please review the log and try again.')
                );
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
                $this->_redirect('faq/*/edit', ['id' => $this->getRequest()->getParam('id')]);
                return;
            }
        }
        $this->messageManager->addError(__('We can\'t find a item to delete.'));
        $this->_redirect('faq/*/');
    }
}
