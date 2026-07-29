<?php
namespace Digital\Bookservice\Block;

use Magento\Directory\Model\ResourceModel\Country\CollectionFactory as CountryCollectionFactory;
use Magento\Framework\ObjectManagerInterface;

/**
 * Bookservice content block
 */
class Bookservice extends \Magento\Framework\View\Element\Template
{
    /** @var \Digital\Bookservice\Helper\Data */
    protected $_contactusCollection = null;
    protected $scopeConfig;
    protected $_contactusCollectionFactory;
    protected $_countryCollectionFactory;

    /**
     *
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param CountryCollectionFactory $countryCollectionFactory
     * @param ObjectManagerInterface $objectManager
     * @param array $data
     */

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        CountryCollectionFactory $countryCollectionFactory,
        ObjectManagerInterface $objectManager,
        array $data = []
    ) {
        $this->_countryCollectionFactory = $countryCollectionFactory;
        $this->objectManager = $objectManager;
        parent::__construct(
            $context,
            $data
        );
    }
    public function getCountries()
    {
        $collection = $this->_countryCollectionFactory->create();
        $collection->addFieldToSelect('*');
        return $collection;
    }

    public function getStoreId()
    {
        return $this->_storeManager->getStore()->getId();
    }
}
