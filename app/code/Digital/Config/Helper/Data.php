<?php

namespace Digital\Config\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    public const STORE_PHONE = 'general/store_information/phone';

    public const STORE_EMAIL = 'digitalconfig/footer_links/store_email';
    public const FOOTER_LOGO = 'digitalconfig/footer_links/footer_logo';
    public const FOOTER_LOGO_TEXT = 'digitalconfig/footer_links/logo_text';
    public const FOOTER_PAYMENT_LOGO = 'digitalconfig/footer_links/footer_payment_logo';

    public const SVG_BACKTOTOP = 'digitalconfig/icons/svg_backto_top';
    public const LOGIN_ICON = 'digitalconfig/icons/logoin_icon';
    public const SVG_CONTACT_ICON = 'digitalconfig/icons/contact_icon';
    public const SVG_EMAIL_ICON = 'digitalconfig/icons/email_icon';
    public const SVG_SEARCH_ICON = 'digitalconfig/icons/search_icon';
    public const SVG_CART_ICON = 'digitalconfig/icons/cart_icon';
    public const SVG_LINKEDIN = 'digitalconfig/icons/linkedin_icon';
    public const SVG_YOUTUBE = 'digitalconfig/icons/youtube_icon';
    public const SVG_FACEBOOK = 'digitalconfig/icons/facebook_icon';
    public const SVG_INSTA = 'digitalconfig/icons/insta_icon';
    public const SVG_INCREMENT = 'digitalconfig/icons/increment_icon';
    public const SVG_DECREMENT = 'digitalconfig/icons/decrement_icon';
    public const SVG_EDIT = 'digitalconfig/icons/edit_icon';
    public const SVG_REMOVE = 'digitalconfig/icons/remove_icon';

    public const LINKEDIN_LINK = 'digitalconfig/footer_links/linkedin_link';
    public const YOUTUBE_LINK = 'digitalconfig/footer_links/youtube_link';
    public const FACEBOOK_LINK = 'digitalconfig/footer_links/facebook_link';
    public const INSTA_LINK = 'digitalconfig/footer_links/insta_link';

    public const CMSPAGE_BANNER = 'digitalconfig/view/cms_banner';

    public const BRAND_FIRST = 'digitalconfig/home_brand/brand_first';
    public const BRAND_LAST = 'digitalconfig/home_brand/brand_last';

    public const STORE_INFO_TEMPLATE = "{{var street_line1}}\n" .
        "{{depend street_line2}}{{var street_line2}}\n{{/depend}}" .
        "{{depend city}}{{var city}}{{/depend}}&nbsp;" .
        "{{var region}} {{depend postcode}}{{var postcode}}{{/depend}}" .
        "{{depend hours}}{{var hours}}{{/depend}}";

    /**
     * @var FilterManager
     */
    protected $filterManager;
    protected $attributeCollectionFactory;
    protected $optionFactory;
    protected $_attributeOptionCollection;

    /**
     *
     * @var string
     */

    private $template;

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Cms\Model\Page $page,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Store\Model\Information $storeInformation,
        \Magento\Store\Model\StoreManagerInterface $storeInterface,
        \Magento\Framework\Filter\FilterManager $filterManager,
        \Magento\Eav\Model\Config $attributeCollectionFactory,
        \Magento\Eav\Api\Data\AttributeOptionInterfaceFactory $optionFactory,
        \Magento\Eav\Model\ResourceModel\Entity\Attribute\Option\Collection $attributeOptionCollection,
        $template = self::STORE_INFO_TEMPLATE
    ) {
        parent::__construct($context);
        $this->_page = $page;
        $this->_scopeConfig = $scopeConfig;
        $this->_storeInformation = $storeInformation;
        $this->_storeInterface = $storeInterface;
        $this->filterManager = $filterManager;
        $this->template = $template;
        $this->_attributeCollectionFactory = $attributeCollectionFactory;
        $this->optionFactory = $optionFactory;
        $this->_attributeOptionCollection = $attributeOptionCollection;
    }

    public function getConfig($config_path)
    {
        return $this->_scopeConfig->getValue($config_path, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getStore()
    {
        return $this->_storeInterface->getStore();
    }

    /* Media Path*/
    public function getMediaPath()
    {
        $mediaUrl = $this->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        return $mediaUrl;
    }
    /* Media Path*/

    /* SVG Icons */
    public function getSignInIcon()
    {
        return $this->getConfig(self::LOGIN_ICON);
    }

    public function getContactIcon()
    {
        return $this->getConfig(self::SVG_CONTACT_ICON);
    }

    public function getEmailIcon()
    {
        return $this->getConfig(self::SVG_EMAIL_ICON);
    }

    public function getSearchIcon()
    {
        return $this->getConfig(self::SVG_SEARCH_ICON);
    }

    public function getCartIcon()
    {
        return $this->getConfig(self::SVG_CART_ICON);
    }

    public function getBackToTopIcon()
    {
        return $this->getConfig(self::SVG_BACKTOTOP);
    }

    public function getLinkedinSvgIcon()
    {
        return $this->getConfig(self::SVG_LINKEDIN);
    }

    public function getYoutubeSvgIcon()
    {
        return $this->getConfig(self::SVG_YOUTUBE);
    }

    public function getFacebookSvgIcon()
    {
        return $this->getConfig(self::SVG_FACEBOOK);
    }

    public function getInstaSvgIcon()
    {
        return $this->getConfig(self::SVG_INSTA);
    }

    public function getIncrementSvgIcon()
    {
        return $this->getConfig(self::SVG_INCREMENT);
    }

    public function getDecrementSvgIcon()
    {
        return $this->getConfig(self::SVG_DECREMENT);
    }
    public function getRemoveSvgIcon()
    {
        return $this->getConfig(self::SVG_REMOVE);
    }
    public function getEditSvgIcon()
    {
        return $this->getConfig(self::SVG_EDIT);
    }
    /* SVG Icons */

    /* Brand Configuration */
    public function getFirstBrand()
    {
        return $this->getConfig(self::BRAND_FIRST);
    }

    public function getLastBrand()
    {
        return $this->getConfig(self::BRAND_LAST);
    }

    public function getOptionDatabyId()
    {
        $optionValue = 17;
        $optionFactory = $this->optionFactory->create();
        $optionFactory->load($optionValue); // load by option value
        $attributeId = $optionFactory->getAttributeId(); // atribute id of given option value
        $optionData = $this->_attributeOptionCollection
            ->setPositionOrder('asc')
            ->setAttributeFilter($attributeId)
            ->setIdFilter($optionValue)
            ->setStoreFilter()
            ->load(); // load option data by attribute id and given option value
        $modifiemoi = $optionData->getFirstItem();
    }
    /* Brand Configuration */

    public function getLinkedinLink()
    {
        return $this->getConfig(self::LINKEDIN_LINK);
    }

    public function getYoutubeLink()
    {
        return $this->getConfig(self::YOUTUBE_LINK);
    }

    public function getFacebookLink()
    {
        return $this->getConfig(self::FACEBOOK_LINK);
    }

    public function getInstaLink()
    {
        return $this->getConfig(self::INSTA_LINK);
    }

    public function getCmsPageBanner()
    {
        return $this->getMediaPath() . 'wysiwyg/cms/' . $this->getConfig(self::CMSPAGE_BANNER);
    }

    public function getCmsPageTitle()
    {
        if ($this->_page->getId()) {
            return $pageTitle = $this->_page->getTitle();
        }
    }

    public function getShowBanner()
    {
        if ($this->_page->getId()) {
            return $showBanner = $this->_page->getShowBanner();
        }
    }

    public function getStoreEmailAddress()
    {
        return $this->getConfig(self::STORE_EMAIL);
    }

    public function getStorePhoneNumber()
    {
        return $this->getConfig(self::STORE_PHONE);
    }

    public function getFooterLogo()
    {
        $footerLogo = $this->getConfig(self::FOOTER_LOGO);
        if ($footerLogo) {
            return $this->getMediaPath() . 'logo/footer/' . $footerLogo;
        }
        return '';
    }

    public function getFooterPaymentLogo()
    {
        $footerLogo = $this->getConfig(self::FOOTER_PAYMENT_LOGO);
        if ($footerLogo) {
            return $this->getMediaPath() . 'logo/footer/' . $footerLogo;
        }
        return '';
    }

    public function getStoreInformation()
    {
        return $this->_storeInformation->getStoreInformationObject($this->getStore());
    }

    public function getFormattedAddress()
    {
        $address = '';
        $storeInfo = $this->getStoreInformation();
        $address = $this->filterManager->template(
            $this->template,
            ['variables' => $storeInfo->getData()]
        );
        if ($address) {
            $address = nl2br($address);
        }
        return $address;
    }

    public function fetchAttributeOptions($attrCode)
    {
        $attribute = $this->_attributeCollectionFactory->getAttribute('catalog_product', $attrCode);
        $allOptions = $attribute->getSource()->getAllOptions();
        $attrOptions = [];
        foreach ($allOptions as $instance) {
            $attrOptions[] = ['value' => $instance['value'], 'label' => $instance['label']];
        }
        return $attrOptions;
    }
}
