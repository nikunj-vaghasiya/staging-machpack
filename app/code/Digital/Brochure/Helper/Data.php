<?php
/**
 * Bookservice data helper
 */
namespace Digital\Brochure\Helper;

use Magento\Store\Model\ScopeInterface;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /**
     * Path to store config where count of bookservice posts per page is stored
     *
     * @var string
     */

    public const XML_PATH_BROCHURE_BANNER = "brochure/genaral_setting/main_banner";

    protected $_storeManager;

    /**
     *
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     * @param \Magento\Store\Model\StoreManagerInterface $storeInterface
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Store\Model\StoreManagerInterface $storeInterface
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->_storeInterface = $storeInterface;
        parent::__construct($context);
    }

    /*Get Store Config Path*/
    public function getStoreScope()
    {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        return $storeScope;
    }
    /*Get Store Config Path*/

    public function getMediaPath()
    {
        $mediaUrl = $this->_storeInterface
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl;
    }

    public function getBrochureBanner()
    {
        $storeScope = $this->getStoreScope();
        return $this->getMediaPath() . 'wysiwyg/brochure/' .
        $this->scopeConfig->getValue(self::XML_PATH_BROCHURE_BANNER, $storeScope);
    }
}
