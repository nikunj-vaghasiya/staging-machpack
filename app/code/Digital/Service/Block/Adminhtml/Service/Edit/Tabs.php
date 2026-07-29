<?php
namespace Digital\Service\Block\Adminhtml\Service\Edit;

/**
 * Admin service left menu
 */
class Tabs extends \Magento\Backend\Block\Widget\Tabs
{
    /**
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('page_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Explore Information'));
    }
}
