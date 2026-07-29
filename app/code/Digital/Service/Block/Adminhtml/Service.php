<?php
/**
 * Adminhtml service list block
 *
 */
namespace Digital\Service\Block\Adminhtml;

class Service extends \Magento\Backend\Block\Widget\Grid\Container
{
    /**
     * Constructor
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_controller = 'adminhtml_service';
        $this->_blockGroup = 'Digital_Service';
        $this->_headerText = __('Explore');
        $this->_addButtonLabel = __('Add New Explore');
        parent::_construct();
        /*if ($this->_isAllowedAction('Digital_Service::manage')) {
            $this->buttonList->update('add', 'label', __('Add New Explore'));
        } else {
            $this->buttonList->remove('add');
        }*/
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
