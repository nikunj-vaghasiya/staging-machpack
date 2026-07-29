<?php
namespace Zdcs\Digital\Helper;

use Amasty\ShopbyBase\Model\ResourceModel\OptionSetting\CollectionFactory as OptionSettingCollectionFactory;
use Amasty\ShopbyBrand\Helper\Data as DataHelper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    public const AD_IMAGE = 'digitalconfig/home_topmenu/ad_banner';
    public const AD_IMAGETITLE = 'digitalconfig/home_topmenu/ad_title';
    public const AD_IMAGEURL = 'digitalconfig/home_topmenu/ad_url';
    public const BULKY_ITEM_ICON = 'digitalconfig/icons/bulky_item_icon';
    public const BULKY_ITEM_MESSAGE = 'digitalconfig/cart_bulky/message';
    public const BULKY_ITEM_TEXT = 'Bulky Item';
    public const BULKY_IMAGE = 'bulky-icon1.png';

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\App\Request\Http $request,
        \Magento\Framework\Filesystem $filesystem,
        \Magento\Framework\Image\AdapterFactory $imageFactory,
        \Magento\CatalogInventory\Api\StockRegistryInterface $stockRegistry,
        \Magento\Catalog\Model\Category $category,
        \Magento\Framework\ObjectManagerInterface $objectmanager,
        \Magento\Catalog\Model\ProductRepository $productRepository,
        \Magento\Store\Model\StoreManagerInterface $storeInterface,
        DataHelper $helper,
        OptionSettingCollectionFactory $optionSettingCollectionFactory,
        \Magento\Eav\Model\Config $eavConfig,
        \Magento\Framework\App\RequestInterface $httpRequest,
        \Magento\Wishlist\Helper\Data $wishlistData
    ) {
        parent::__construct($context);
        $this->_customerSession = $customerSession;
        $this->_scopeConfig = $scopeConfig;
        $this->registry = $registry;
        $this->_request = $request;
        $this->_filesystem = $filesystem;
        $this->_imageFactory = $imageFactory;
        $this->stockRegistry = $stockRegistry;
        $this->_category = $category;
        $this->objectManager = $objectmanager;
        $this->productRepository = $productRepository;
        $this->_storeInterface = $storeInterface;
        $this->optionSettingCollectionFactory = $optionSettingCollectionFactory;
        $this->helper = $helper;
        $this->eavConfig = $eavConfig;
        $this->request = $httpRequest;
        $this->wishlistData = $wishlistData;
    }

    public function getConfig($config_path)
    {
        return $this->_scopeConfig->getValue($config_path, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }
    /* Customer Login */
    public function isCustomerLogin()
    {
        return $this->_customerSession->isLoggedIn();
    }
    /* Customer Login */

    /* Media Path*/
    public function getMediaPath()
    {
        $mediaUrl = $this->_storeInterface
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl;
    }
    public function getBadcharacter($custDetail)
    {
        $flag = false;

        /* Chinese validation start */
        /*@codingStandardsIgnoreStart*/
        for ($i = 0; $i < count($custDetail); $i++) {
            if (preg_match("/^\p{Han}+$/u", trim($custDetail[$i]))) {
                $flag = true;
                break;
            } else {
                $badnameArr = ['开发票', '验后付款'];
                for ($x = 0; $x < count($badnameArr); $x++) {
                    if ((strpos($custDetail[$i], $badnameArr[$x]) !== false)) {
                        $flag = true;
                        break;
                    }
                }
                $bademailArr = ['@qq', '@cnyongfeng', '@163.', '@169.', '@126.', '@139.', '@sina', '@yahoo.com.cn', '@aliyun'];
                for ($x = 0; $x < count($bademailArr); $x++) {
                    if (strpos($custDetail[$i], $bademailArr[$x]) !== false) {
                        $flag = true;
                        break;
                    }
                }
            }
        }
        /*@codingStandardsIgnoreEnd*/

        return $flag;
    }
    public function isNonEnglishString($string = '')
    {
        $flag = false;
        $string = trim($string);
        $badnameArr = ['drive.google.com', 'drive.google'];
        /*@codingStandardsIgnoreStart*/
        for ($x = 0; $x < count($badnameArr); $x++) {
            if (strpos($string, $badnameArr[$x]) !== false) {
                $flag = true;
            }
        }
        /*@codingStandardsIgnoreEnd*/
        if ($flag == false) {
            $flag = (bool) (!preg_match("/^[A-Za-z0-9_! \"#$%&'~`|()\[\]{}<>*+,\-.\\:\/;=?@^_ \s\n]+$/", $string));
        }
        return $flag;
    }
    public function getBaseUrl()
    {
        return $this->_storeInterface->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_WEB);
    }
    /*Get Current Category*/
    public function getCurrentCategory()
    {
        return $this->registry->registry('current_category');
    }
    /*Get Current Category*/
    public function getQty($_product)
    {
        $productStock = $this->stockRegistry->getStockItem($_product->getId());
        return (int) $productStock->getQty();
    }
    public function getDefaultLazyImage()
    {
        return $this->getMediaPath() . 'logo/blank-img.gif';
    }
    public function checkDevice()
    {
        $userAgent = $this->request->getServer('HTTP_USER_AGENT');
        /*Mobile*/
        $iphone = strpos($userAgent, "iPhone");
        $android = strpos($userAgent, "Android");
        $mobile = strpos($userAgent, "Mobile");
        $nexus = strpos($userAgent, "Nexus");
        $palmpre = strpos($userAgent, "webOS");
        $berry = strpos($userAgent, "BlackBerry");
        $ipod = strpos($userAgent, "iPod");
        /* Tablet*/
        $ipad = strpos(strtolower($userAgent), "ipad");
        $playbook = strpos(strtolower($userAgent), "playbook");
        $kindle = strpos(strtolower($userAgent), "kindle");
        $tablet = strpos(strtolower($userAgent), "tablet");
        $macintosh = strpos(strtolower($userAgent), "macintosh");
        $iPadProAir = strpos(strtolower($userAgent), "os x 10_15");

        if ($iphone || ($android && $mobile && !$nexus) || $palmpre || $ipod || $berry == true) {
            return 1;
        } elseif ($ipad || ($macintosh && $iPadProAir) || ($android && $tablet && !$nexus) || $kindle || $playbook == true) {
            return 2;
        }
        return 0;
    }
    public function getAdImage()
    {
        return $this->getConfig(self::AD_IMAGE);
    }

    public function getAdImageTitle()
    {
        return $this->getConfig(self::AD_IMAGETITLE);
    }

    public function getAdImageUrl()
    {
        return $this->getConfig(self::AD_IMAGEURL);
    }

    public function getBrandImage($value)
    {
        $attribute = $this->eavConfig->getAttribute('catalog_product', 'brand');
        $options = $attribute->getSource()->getAllOptions();
        $val = '';
        foreach ($options as $key) {

            if ($key['label'] == $value) {
                $val = $key['value'];
            }
        }

        $filterCode = \Amasty\ShopbyBase\Helper\FilterSetting::ATTR_PREFIX .
        $this->helper->getBrandAttributeCode();
        $stores = [0, $this->_storeInterface->getStore()->getId()];
        $collection = $this->optionSettingCollectionFactory->create()
            ->addFieldToFilter('store_id', $stores)
            ->addFieldToFilter('filter_code', $filterCode)
            ->addFieldToFilter('value', $val)
            ->addOrder('store_id', 'ASC');
        return $collection;
    }

    public function getModuleName()
    {
        return $this->_request->getModuleName();
    }

    public function getResizedImage($img, $width, $height)
    {
        /*@codingStandardsIgnoreStart*/
        $absolutePath = $this->_filesystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA)->getAbsolutePath() . 'catalog/category/' . $img;
        if (!file_exists($this->_filesystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA)->getAbsolutePath() . '/catalog/category/resized')) {
            mkdir($this->_filesystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA)->getAbsolutePath() . 'catalog/category/resized', '775', true);
        }
        $imageResized = $this->_filesystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA)->getAbsolutePath() . 'catalog/category/resized/' . $img;
        /*@codingStandardsIgnoreEnd*/
        $imageResize = $this->_imageFactory->create();
        $imageResize->open($absolutePath);
        $imageResize->constrainOnly(true);
        $imageResize->keepTransparency(true);
        $imageResize->keepFrame(false);
        $imageResize->keepAspectRatio(false);
        $imageResize->resize($width, $height);
        $destination = $imageResized;
        $imageResize->save($destination);
        $resizedURL = $this->getMediaPath() . 'catalog/category/resized/' . $img;
        return $resizedURL;
    }

    public function getFastDelivery()
    {
        $product = $this->objectManager->get(\Magento\Framework\Registry::class)->registry('current_product');
        $productid = $product->getId();
        $product = $this->productRepository->getById($productid);
        return $product->getFastDelivery();
    }

    public function getProductData()
    {
        $product = $this->objectManager->get(\Magento\Framework\Registry::class)->registry('current_product');
        $productid = $product->getId();
        return $productid;
    }

    public function getBulkyItemIcon()
    {
        return $this->getConfig(self::BULKY_ITEM_ICON);
    }

    public function getBulkyMessage()
    {
        return $this->getConfig(self::BULKY_ITEM_MESSAGE);
    }

    public function getBulkyItemFromChild($product)
    {
        if ($product && $product->getTypeId() == 'grouped') {
            $childProducts = $product->getTypeInstance()->getUsedProducts($product);
            foreach ($childProducts as $child) {
                if ($child->getBulkyItem()) {
                    return $isBulkyItem = $child->getBulkyItem();
                }
            }
        }
        return false;
    }

    public function getBulkyImage()
    {
        return $this->getMediaPath() . 'wysiwyg/' . self::BULKY_IMAGE;
    }

    public function getAddedInWishlistClass($product)
    {
        $wishlistClass = '';
        if($this->isCustomerLogin() && $product && !empty($product)){
            $wishlistCollection = $this->wishlistData->getWishlistItemCollection();
            foreach ($wishlistCollection as $wishlistItem){
                if($product->getId() == $wishlistItem->getProduct()->getId()){
                    $wishlistClass = " is_wishlist";
                }
            }
        }
        return $wishlistClass;
    }
}
