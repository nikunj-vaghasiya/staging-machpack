<?php
namespace Digital\Contactus\Block;

use Magento\Directory\Model\ResourceModel\Country\CollectionFactory as CountryCollectionFactory;
use Magento\Framework\ObjectManagerInterface;

/**
 * Contactus content block
 */
class Contactus extends \Magento\Framework\View\Element\Template
{
    /** @var \Digital\Contactus\Helper\Data */
    protected $_contactusCollection = null;
    protected $scopeConfig;
    protected $_contactusCollectionFactory;
    protected $_countryCollectionFactory;
    
    /**
     *
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Digital\Contactus\Model\ResourceModel\Contactus\CollectionFactory $contactusCollectionFactory
     * @param array $data
     */
    /* @codingStandardsIgnoreStart */
    protected function _prepareLayout()
    {
        return parent::_prepareLayout();
    }
    /* @codingStandardsIgnoreEnd */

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
