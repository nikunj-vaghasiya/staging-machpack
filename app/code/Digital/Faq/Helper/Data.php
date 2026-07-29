<?php
/**
 * Copyright © 2015 AionNext Ltd. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Digital\Faq\Helper;

/**
 * Aion Test helper
 */
class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /**
     * Path to store config if extension is enabled
     *
     * @var string
     */
    public const XML_PATH_ENABLED = 'faq_section/general_group/frontend_enable';

    /* const XML_PATH_SEARCH_ENABLED = 'faq_section/general_group/enable_search';

    const XML_PATH_AJAX_ENABLED = 'faq_section/general_group/enable_ajax';*/

    public const FAQ_BANNER_IMAGE = 'faq_section/general_group/faq_banner';
    public const XML_PATH_FAQ_BANNER = "faq_section/general_group/main_banner";

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeInterface
    ) {
        parent::__construct($context);
        $this->_storeInterface = $storeInterface;
    }

    /**
     * Check if extension enabled
     *
     * @return string|null
     */
    public function isEnabled()
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /*Get Store Config Path*/
    public function getStoreScope()
    {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        return $storeScope;
    }
    /*Get Store Config Path*/

    /*public function isDisplaySearch()
    {
    return $this->scopeConfig->isSetFlag(
    self::XML_PATH_SEARCH_ENABLED,
    \Magento\Store\Model\ScopeInterface::SCOPE_STORE
    );
    }

    public function isEnableAjax()
    {
    return $this->scopeConfig->isSetFlag(
    self::XML_PATH_AJAX_ENABLED,
    \Magento\Store\Model\ScopeInterface::SCOPE_STORE
    );
    } */

    public function getFaqBanner()
    {
        $media_dir = $this->_storeInterface
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $media_dir . 'digital/faq/' . $this->getImageName();
    }

    public function getImageName()
    {
        return $this->scopeConfig->getValue(self::FAQ_BANNER_IMAGE, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getMediaPath()
    {
        $mediaUrl = $this->_storeInterface
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl;
    }

    public function getFaqsBanner()
    {
        $storeScope = $this->getStoreScope();
        return $this->getMediaPath() . 'wysiwyg/faq/' .
        $this->scopeConfig->getValue(self::XML_PATH_FAQ_BANNER, $storeScope);
    }
}
