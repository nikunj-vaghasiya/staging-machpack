<?php

/**
 * Homeboxes Form Image File Element Block
 */
namespace Digital\Service\Block\Adminhtml\Service\Helper\Renderer;

class Image extends \Magento\Backend\Block\Widget\Grid\Column\Renderer\AbstractRenderer
{

    protected $_storeManager;

    protected $_serviceFactory;

    public function __construct(
        \Magento\Backend\Block\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Digital\Service\Model\Service $serviceFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->_storeManager = $storeManager;
        $this->_serviceFactory = $serviceFactory;
    }

    public function render(\Magento\Framework\DataObject $row)
    {
        $srcImage = '';
        $storeViewId = $this->getRequest()->getParam('store');
        $boxes = $this->_serviceFactory->load($row->getId());
        $srcImage = $this->_storeManager->getStore()->getBaseUrl(
            \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
        ) . $boxes->getImage();
        if ($srcImage && $boxes->getImage()) {
            return '<image width="150" height="50" src ="' . $srcImage . '" alt="' . $boxes->getImage() . '" >';
        }
        return '<span>No Image Found</span>';
    }
}
