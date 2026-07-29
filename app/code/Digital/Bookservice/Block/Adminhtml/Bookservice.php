<?php
/**
 * Adminhtml bookservice list block
 *
 */
namespace Digital\Bookservice\Block\Adminhtml;

class Bookservice extends \Magento\Backend\Block\Widget\Grid\Container
{
    /**
     * Constructor
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_controller = 'adminhtml_bookservice';
        $this->_blockGroup = 'Digital_Bookservice';
        $this->_headerText = __('Bookservice');
        $this->_addButtonLabel = __('Add New Bookservice');
        parent::_construct();
        if ($this->_isAllowedAction('Digital_Bookservice::save')) {
            $this->buttonList->update('add', 'label', __('Add New Bookservice'));
        } else {
            $this->buttonList->remove('add');
        }
        $this->buttonList->remove('add');
    }

    /**
     * Check permission for passed action
     *
     * @param string $resourceId
     * @return bool
     */
    protected function _isAllowedAction($resourceId)
    {
        return $this->_authorization->isAllowed($resourceId);
    }
}
