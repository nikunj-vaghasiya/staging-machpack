<?php

namespace Zdcs\Digital\Block\Page;

use \Magento\Framework\View\Element\AbstractBlock;

class Canonical extends AbstractBlock
{

    /** @var \Magento\Cms\Model\Page */
    protected $_page;

    /** @var \Hhennes\Cms\Helper\Data */
    protected $_helper;

    /**
     * Canonical constructor.
     * @param \Magento\Framework\View\Element\Context $context
     * @param array $data
     * @param \Magento\Cms\Model\Page $page
     * @param \Hhennes\Cms\Helper\Data $helper
     */
    public function __construct(
        \Magento\Framework\View\Element\Context $context,
        \Magento\Cms\Model\Page $page,
        array $data = []
    ) {
        $this->_page = $page;
        parent::__construct($context, $data);
    }

    /**
     *
     * @return \Magento\Cms\Model\Page
     */
    public function getPage()
    {
        return $this->_page;
    }

    /**
     * Get Canonical Page Url ( with or without trailing / )
     */
    public function getCanonicalPageUrl()
    {
        $custom_canonical = $this->_page->getCmsCustomCanonical();
        if ($this->getPage()) {
            if ($custom_canonical) {
                $url = $custom_canonical;
            } else {
                $url = $this->getUrl() . $this->getPage()->getIdentifier();
            }
            return $url;
        } else {
            return false;
        }
    }

    /**
     * Display block
     */
    public function _toHtml()
    {
        if ($this->getCanonicalPageUrl()) {
            return "\n" . '<link rel="canonical" href="' . $this->getCanonicalPageUrl() . '"/>' . "\n";
        }
        return '';
    }
}
