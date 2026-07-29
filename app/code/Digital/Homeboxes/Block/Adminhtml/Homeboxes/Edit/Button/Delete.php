<?php

namespace Digital\Homeboxes\Block\Adminhtml\Homeboxes\Edit\Button;

use Magento\Backend\Block\Widget\Context;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class Delete extends Generic implements ButtonProviderInterface
{
    protected $context;

    public function __construct(
        Context $context
    ) {
        $this->context = $context;
    }

    public function getButtonData()
    {
        $data = [];
        $homeboxes_id = $this->context->getRequest()->getParam('homeboxes_id');
        if ($homeboxes_id) {
            $data = [
                'label' => __('Delete'),
                'class' => 'delete',
                'on_click' => 'deleteConfirm(\'' . __(
                    'Are you sure you want to delete this?'
                ) . '\', \'' . $this->getDeleteUrl() . '\')',
                'sort_order' => 20,
            ];
        }
        return $data;
    }

    public function getDeleteUrl()
    {
        $homeboxes_id = $this->context->getRequest()->getParam('homeboxes_id');
        return $this->getUrl('*/*/delete', ['homeboxes_id' => $homeboxes_id]);
    }
}
