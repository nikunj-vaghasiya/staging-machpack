<?php

namespace Digital\Homeboxes\Block;

/**
 * Homeboxes content block
 */

class Homeboxes extends \Magento\Framework\View\Element\Template
{

    /**
     * Homeboxes
     *
     * @var Digital\Homeboxes\Model\ResourceModel\Homeboxes\Collection
     */
    protected $_homeboxesCollection = null;
    public const ALL_STORE_ID = 0;
    protected $imageFor = [\Digital\Homeboxes\Helper\Data::DESKTOP_VALUE,
        \Digital\Homeboxes\Helper\Data::COMBINE_VALUE];
    /**
     * Homeboxes factory
     *
     * @var \Digital\Homeboxes\Model\HomeboxesFactory
     */
    protected $_homeboxesCollectionFactory;
    /** @var \Digital\Homeboxes\Helper\Data */
    protected $_dataHelper;
    protected $_filesystem;
    protected $_imageFactory;
    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Digital\Homeboxes\Model\ResourceModel\Homeboxes\CollectionFactory $homeboxesCollectionFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\App\Filesystem\DirectoryList $directory_list,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Framework\Filesystem $_filesystem,
        \Magento\Framework\Image\AdapterFactory $imageFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Digital\Homeboxes\Model\ResourceModel\Homeboxes\CollectionFactory $homeboxesCollectionFactory,
        \Digital\Homeboxes\Helper\Data $dataHelper,
        array $data = []
    ) {
        $this->_homeboxesCollectionFactory = $homeboxesCollectionFactory;
        $this->directory_list = $directory_list;
        $this->_filesystem = $context->getFileSystem();
        $this->_customerSession = $customerSession;
        $this->_storeManager = $storeManager;
        $this->_imageFactory = $imageFactory;
        $this->_dataHelper = $dataHelper;
        parent::__construct(
            $context,
            $data
        );
    }
    /**
     * Retrieve homeboxes collection
     *
     * @return Digital\Homeboxes\Model\ResourceModel\Homeboxes\Collection
     */

    protected function _getCollection()
    {
        $collection = $this->_homeboxesCollectionFactory->create();
        return $collection;
    }

    public function getStoreId()
    {
        return (int) $this->_storeManager->getStore()->getId();
    }

    /**
     * Retrieve prepared homeboxes collection
     *
     * @return Digital\Homeboxes\Model\ResourceModel\Homeboxes\Collection
     */
    public function getCollection()
    {
        if ($this->_homeboxesCollection === null) {
            $imageFor = $this->checkDevice();
            $this->_homeboxesCollection = $this->_getCollection();
            $this->_homeboxesCollection->addFieldToFilter("stores", [
                ['finset' => [self::ALL_STORE_ID]],
                ['finset' => [$this->getStoreId()]],
            ]);
            $this->_homeboxesCollection->addFieldToFilter("status", \Digital\Homeboxes\Model\Status::STATUS_ENABLED);
            $this->_homeboxesCollection->setOrder('sort_order, homeboxes_id', 'ASC DESC');
            $this->_homeboxesCollection->getSelect()->limit(3);
        }
        return $this->_homeboxesCollection;
    }

    public function checkDevice()
    {
        $device = $this->_dataHelper->checkDevice();
        if ($device == 1) {
            /*For Mobile and Combine Banner*/
            return $this->_dataHelper->getMobileArray();
        }
        /*For Desktop and Combine Banner*/
        return $this->_dataHelper->getDesktopArray();
    }

    public function getMediaPath()
    {
        return $this->_filesystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA);
    }

    /**
     * Fetch the current page for the homeboxes list
     *
     * @return int
     */
    /**
     * Return URL to item's view page
     *
     * @param Digital\Homeboxes\Model\Homeboxes $homeboxesItem
     * @return string
     */
    public function getItemUrl($homeboxesItem)
    {
        return $this->getUrl('*/*/view', ['id' => $homeboxesItem->getId()]);
    }

    /**
     * Return URL for resized Homeboxes Item image
     *
     * @param Digital\Homeboxes\Model\Homeboxes $item
     * @param integer $width
     * @return string|false
     */

    public function getImage($image)
    {
        $media_dir = $this->_storeManager->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        return $media_dir . $image;
    }

    public function getImageUrl($item, $width)
    {
        return $this->_dataHelper->resize($item, $width);
    }

    public function resize($image, $width = null, $height = null)
    {
        $absolutePath = $this->_filesystem
            ->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA)->getAbsolutePath() . $image;
        $imageResized = $this->_filesystem
            ->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA)
            ->getAbsolutePath('resized/' . $width . '/') . $image;
        //create image factory...
        $imageResize = $this->_imageFactory->create();
        $imageResize->open($absolutePath);
        $imageResize->constrainOnly(true);
        $imageResize->keepTransparency(true);
        $imageResize->keepFrame(false);
        $imageResize->keepAspectRatio(false);
        $imageResize->resize($width, $height);
        //destination folder
        $destination = $imageResized;
        //save image
        $imageResize->save($destination);
        $resizedURL = $this->_storeManager->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . 'resized/' . $width . '/' . $image;
        return $resizedURL;
    }
}
