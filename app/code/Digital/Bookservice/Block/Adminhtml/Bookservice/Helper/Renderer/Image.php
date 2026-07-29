<?php

namespace Digital\Bookservice\Block\Adminhtml\Bookservice\Helper\Renderer;

class Image extends \Magento\Backend\Block\Widget\Grid\Column\Renderer\AbstractRenderer
{
    protected $_storeManager;

    protected $_bannerFactory;

    public function __construct(
        \Magento\Backend\Block\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Digital\Bookservice\Model\Bookservice $bannerFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->_storeManager = $storeManager;
        $this->_bannerFactory = $bannerFactory;
    }

    public function render(\Magento\Framework\DataObject $row)
    {
        $srcImage = '';
        $banner = $this->_bannerFactory->load($row->getId());
        $srcImage = $this->_storeManager->getStore()->getBaseUrl(
            \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
        ) . $banner->getImage();
        /*@codingStandardsIgnoreStart*/
        if (@GetImageSize($srcImage)) {
            return '<image width="150" height="50" src ="' . $srcImage . '" alt="' . $banner->getImage() . '" >';
        }
        /*@codingStandardsIgnoreEnd*/
        return '<span>No Image Found.</span>';
    }
}
