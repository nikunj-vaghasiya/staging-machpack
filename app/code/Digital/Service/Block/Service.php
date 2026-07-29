<?php

namespace Digital\Service\Block;

use Magento\Framework\ObjectManagerInterface;

/**
 * Service content block
 */
class Service extends \Magento\Framework\View\Element\Template
{
    /**
     * Service
     *
     * @var Digital\Service\Model\ResourceModel\Service\Collection
     */
    protected $_serviceCollection = null;

    public const ALL_STORE_ID = 0;
    /**
     * Service factory
     *
     * @var \Digital\Service\Model\ServiceFactory
     */
    protected $_serviceCollectionFactory;

    /** @var \Digital\Service\Helper\Data */
    protected $_dataHelper;

    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Digital\Service\Model\ResourceModel\Service\CollectionFactory $serviceCollectionFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Digital\Service\Model\ResourceModel\Service\CollectionFactory $serviceCollectionFactory,
        ObjectManagerInterface $objectManager,
        \Digital\Service\Helper\Data $dataHelper,
        array $data = []
    ) {
        $this->_serviceCollectionFactory = $serviceCollectionFactory;
        $this->_dataHelper = $dataHelper;
        $this->objectManager = $objectManager;
        parent::__construct(
            $context,
            $data
        );
    }

    /**
     * Retrieve service collection
     *
     * @return Digital\Service\Model\ResourceModel\Service\Collection
     */
    public function isEnabledModule()
    {
        return $this->_dataHelper->isEnabled();
    }

    protected function _getCollection()
    {
        $collection = $this->_serviceCollectionFactory->create();
        return $collection;
    }

    /**
     * Retrieve prepared service collection
     *
     * @return Digital\Service\Model\ResourceModel\Service\Collection
     */
    public function getCollection()
    {
        if ($this->_serviceCollection === null) {
            $this->_serviceCollection = $this->_getCollection();
            $serivceCollection = $this->_serviceCollection->addFieldToSelect(
                ['service_id', 'name', 'image', 'short_description', 'link', 'status', 'rank'])
                ->addFieldToFilter("status", \Digital\Service\Model\Status::STATUS_ENABLED)
            /*->addFieldToFilter("stores", array(
            array('finset'=> array(self::ALL_STORE_ID)),
            array('finset'=> array($this->getStoreId())),
            ))*/
                ->setOrder('main_table.rank, service_id', "ASC DESC");
            $serivceCollection->getSelect()->limit(5);
            $this->_serviceCollection = $serivceCollection;
        }

        return $this->_serviceCollection;
    }

    public function getImageUrl($image = '')
    {
        $media_dir = $this->objectManager->get(\Magento\Store\Model\StoreManagerInterface::class)
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $media_dir . $image;
    }
}
