<?php
namespace Digital\Homebanner\Block;

use Magento\Framework\ObjectManagerInterface;

class Homebanner extends \Magento\Framework\View\Element\Template
{
    /* @codingStandardsIgnoreStart */
    protected function _prepareLayout()
    {
        return parent::_prepareLayout();
    }
    /* @codingStandardsIgnoreStart */
    const ALL_STORE_ID = 0;
    protected $_homebanner;
    protected $_bannerHelper;
    protected $bannerFor = [\Digital\Homebanner\Helper\Data::DESKTOP_VALUE,
        \Digital\Homebanner\Helper\Data::COMBINE_VALUE];
    protected $device = 0;
    protected $_bannerCollection = null;
    protected $_videoCollection = null;

    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        \Digital\Homebanner\Model\Homebanner $homebanner,
        ObjectManagerInterface $objectManager,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Digital\Homebanner\Helper\Data $bannerHelper,
        array $data = []
    ) {

        parent::__construct($context, $data);
        $this->_homebanner = $homebanner;
        $this->objectManager = $objectManager;
        $this->_storeManager = $storeManager;
        $this->_bannerHelper = $bannerHelper;
    }

    public function getStoreId()
    {
        return (int) $this->_storeManager->getStore()->getId();
    }

    protected function _getBannerCollection()
    {
        if ($this->_bannerCollection === null) {
            $bannerFor = $this->checkDevice();
            $bannerCollection = $this->_homebanner->getCollection()
                ->addFieldToSelect(['mobile_image', 'tablet_image', 'image', 'banner_url',
                    'sort_order', 'status', 'banner_title'])
                ->addFieldToFilter("status", \Digital\Homebanner\Model\Status::STATUS_ENABLED)
            /*->addFieldToFilter("banner_use",array("in" => $bannerFor))*/
                ->addFieldToFilter("stores", [
                    ['finset' => [self::ALL_STORE_ID]],
                    ['finset' => [$this->getStoreId()]],
                ])
                ->setOrder('sort_order, banner_id', "ASC DESC");
            $this->_bannerCollection = $bannerCollection;
        }
        return $this->_bannerCollection;
    }

    public function getLoadedBannerCollection()
    {
        return $this->_getBannerCollection();
    }

    public function isEnabled()
    {
        return $this->_bannerHelper->isEnabled();
    }

    public function checkDevice()
    {
        $device = $this->_bannerHelper->checkDevice();
        if ($device == 1) {
            /*For Mobile and Combine Banner*/
            return $this->_bannerHelper->getMobileArray();
        } elseif ($device == 2) {
            /*For Tablet and Combine Banner*/
            return $this->_bannerHelper->getTabletArray();
        }
        /*For Desktop and Combine Banner*/
        return $this->_bannerHelper->getDesktopArray();
    }

    public function getImageUrl($image = '')
    {
        $media_dir = $this->objectManager->get(\Magento\Store\Model\StoreManagerInterface::class)
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        return $media_dir . $image;
    }
}
