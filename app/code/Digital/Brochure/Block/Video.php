<?php

namespace Digital\Brochure\Block;

use Magento\Framework\ObjectManagerInterface;

/**
 * Brochure content block
 */
class Video extends \Magento\Framework\View\Element\Template
{
    protected $brochureFactory;
    protected $videocoll;

    public function __construct(
        \Digital\Brochure\Model\BrochureFactory $brochureFactory,
        ObjectManagerInterface $objectManager,
        \Magento\Framework\View\Element\Template\Context $context
    ) {
        $this->brochureFactory = $brochureFactory;
        $this->objectManager = $objectManager;
        parent::__construct($context);
    }

    public function _prepareLayout()
    {
        parent::_prepareLayout();
        $this->pageConfig->getTitle()->set(__('Videos'));
        if ($this->getVideoCollection()) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'digital.video.pager'
            )->setAvailableLimit([6 => 6, 18 => 18, 27 => 27])->setShowPerPage(false)->setCollection(
                $this->getVideoCollection()
            );
            $this->setChild('pager', $pager);
            $this->getVideoCollection()->load();
        }
        return $this;
    }

    public function getPagerHtml()
    {
        return $this->getChildHtml('pager');
    }

    public function getVideoCollection()
    {
        if (!$this->videocoll) {
            $this->videocoll = $this->brochureFactory->create()->getCollection()
                ->addFieldToFilter("status", 1)
                ->addFieldToFilter("file_type", 1)
                ->setOrder('sort_order', 'ASC');
        }
        return $this->videocoll;
    }

    public function getImageUrl($image = '')
    {
        $media_dir = $this->objectManager->get(\Magento\Store\Model\StoreManagerInterface::class)
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        return $media_dir . $image;
    }
}
