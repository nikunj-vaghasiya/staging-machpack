<?php

namespace Digital\Brochure\Block;

use Magento\Framework\ObjectManagerInterface;

/**
 * Brochure content block
 */
class Brochure extends \Magento\Framework\View\Element\Template
{
    protected $brochureFactory;
    protected $pdfcoll;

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
        $this->pageConfig->getTitle()->set(__('Brochures'));
        if ($this->getPdfFileCollection()) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'digital.brochure.pager'
            )->setAvailableLimit([15 => 15, 20 => 20, 45 => 45])->setShowPerPage(false)->setCollection(
                $this->getPdfFileCollection()
            );
            $this->setChild('pager', $pager);
            $this->getPdfFileCollection()->load();
        }
        return $this;
    }

    public function getPagerHtml()
    {
        return $this->getChildHtml('pager');
    }

    public function getPdfFileCollection()
    {
        if (!$this->pdfcoll) {
            $this->pdfcoll = $this->brochureFactory->create()->getCollection()
                ->addFieldToFilter("status", 1)
                ->addFieldToFilter("file_type", 0)
                ->setOrder('sort_order', 'ASC');
        }
        return $this->pdfcoll;
    }
    public function getImageUrl($image = '')
    {
        $media_dir = $this->objectManager->get(\Magento\Store\Model\StoreManagerInterface::class)
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        return $media_dir . $image;
    }
}
