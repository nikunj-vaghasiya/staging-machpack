<?php
/**
 * Contactus data helper
 */
namespace Digital\Contactus\Helper;

use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Store\Model\ScopeInterface;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /**
     * Path to store config where count of contactus posts per page is stored
     *
     * @var string
     */

    private $postData = null;
    private $dataPersistor;

    public const XML_PATH_ENABLE = "contactus/view/enabled";
    public const XML_PATH_SITEKEY = "contactus/view/recapcha_sitekey";
    public const XML_PATH_SECRETKEY = "contactus/view/recapcha_secretkey";
    public const XML_PATH_RECIPIENT_EMAIL = "contactus/view/recipient_email";
    public const XML_PATH_GENERAL_NAME = 'trans_email/ident_general/name';
    public const XML_PATH_GENERAL_EMAIL = 'trans_email/ident_general/email';
    public const XML_PATH_ENQUIRY_BANNER = "contactus/view/main_banner";

    protected $httpFactory;
    protected $_storeManager;
    protected $customerSession;
    protected $inlineTranslation;
    protected $formKey;

    /**
     *
     * @param \Magento\Framework\App\Helper\Context $context
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\Data\Form\FormKey $formKey,
        \Magento\Framework\HTTP\Adapter\FileTransferFactory $httpFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation,
        \Magento\Store\Model\StoreManagerInterface $storeInterface
    ) {
        $this->_scopeConfig = $scopeConfig;
        $this->formKey = $formKey;
        $this->httpFactory = $httpFactory;
        $this->_storeManager = $storeManager;
        $this->_customerSession = $customerSession;
        $this->inlineTranslation = $inlineTranslation;
        $this->_storeInterface = $storeInterface;
        parent::__construct($context);
    }

    public function getFormKey()
    {
        return $this->formKey->getFormKey();
    }

    /*Get Store Config Path*/
    public function getStoreScope()
    {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        return $storeScope;
    }
    /*Get Store Config Path*/

    public function isEnabled()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLE, $storeScope);
    }

    public function getMediaPath()
    {
        $mediaUrl = $this->_storeInterface
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl;
    }

    /* @codingStandardsIgnoreStart */
    public function Sitekey()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->getValue(self::XML_PATH_SITEKEY, $storeScope);
    }

    public function Secretkey()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->getValue(self::XML_PATH_SECRETKEY, $storeScope);
    }

    public function Recipientemail()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->getValue(self::XML_PATH_RECIPIENT_EMAIL, $storeScope);
    }

    public function GeneralName()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->getValue(self::XML_PATH_GENERAL_NAME, $storeScope);
    }

    public function GeneralEmail()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->getValue(self::XML_PATH_GENERAL_EMAIL, $storeScope);
    }

    public function isCustomerLoggedIn()
    {
        return $this->_customerSession;
    }

    public function CustomerEmail()
    {
        return trim($this->_customerSession->getCustomer()->getEmail() ??'');
    }
    /* @codingStandardsIgnoreEnd */

    public function getCustomerPhone()
    {
        return trim($this->_customerSession->getCustomer()->getPhone());
    }

    public function getStoreAbn()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->getValue('general/store_information/abn', $storeScope);
    }

    public function getStreetAddress()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->getValue('general/store_information/street_line1', $storeScope);
    }

    public function getPhoneNumber()
    {
        $storeScope = $this->getStoreScope();
        return $this->scopeConfig->getValue('general/store_information/phone', $storeScope);
    }

    public function getEnquiryBanner()
    {
        $storeScope = $this->getStoreScope();
        return $this->getMediaPath() . 'wysiwyg/enquiry/' . $this->scopeConfig
            ->getValue(self::XML_PATH_ENQUIRY_BANNER, $storeScope);
    }

    public function getPostValue($key)
    {
        if (null === $this->postData) {
            $this->postData = (array) $this->getDataPersistor()->get('cont_form');
            $this->getDataPersistor()->clear('cont_form');
        }

        if (isset($this->postData[$key])) {
            return (string) $this->postData[$key];
        }

        return '';
    }

    private function getDataPersistor()
    {
        if ($this->dataPersistor === null) {
            $this->dataPersistor = ObjectManager::getInstance()
                ->get(DataPersistorInterface::class);
        }

        return $this->dataPersistor;
    }
}
