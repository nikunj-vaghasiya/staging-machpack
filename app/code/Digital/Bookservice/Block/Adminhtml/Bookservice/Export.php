<?php
namespace Digital\Bookservice\Block\Adminhtml\Bookservice;

/**
 * Adminhtml Bookservice grid
 */
class Export extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Digital\Bookservice\Model\ResourceModel\Bookservice\CollectionFactory
     */
    protected $_collectionFactory;

    /**
     * @var \Digital\Bookservice\Model\Bookservice
     */
    protected $_bookservice;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Magento\Config\Model\Config\Source\Yesno $booleanOptions
     * @param \Digital\Bookservice\Model\Bookservice $bookservicePage
     * @param \Digital\Bookservice\Model\ResourceModel\Bookservice\CollectionFactory $collectionFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Magento\Config\Model\Config\Source\Yesno $booleanOptions,
        \Digital\Bookservice\Model\Bookservice $bookservice,
        \Digital\Bookservice\Model\ResourceModel\Bookservice\CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        $this->booleanOptions = $booleanOptions;
        $this->_bookservice = $bookservice;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('bookserviceGrid');
        $this->setDefaultSort('bookservice_id');
        $this->setDefaultDir('DESC');
        $this->setUseAjax(true);
        $this->setSaveParametersInSession(true);
    }

    /**
     * Prepare collection
     *
     * @return \Magento\Backend\Block\Widget\Grid
     */
    protected function _prepareCollection()
    {
        $collection = $this->_collectionFactory->create();
        /* @var $collection \Digital\Bookservice\Model\ResourceModel\Bookservice\Collection */
        $this->setCollection($collection);

        return parent::_prepareCollection();
    }
    /**
     * Prepare columns
     *
     * @return \Magento\Backend\Block\Widget\Grid\Extended
     */
    protected function _prepareColumns()
    {
        $this->addColumn('bookservice_id', [
            'header' => __('ID'),
            'index' => 'bookservice_id',
        ]);
        $this->addColumn('name', ['header' => __('Name'), 'index' => 'name']);
        $this->addColumn('email', ['header' => __('Email'), 'index' => 'email']);
        $this->addColumn('phone', ['header' => __('Phone'), 'index' => 'phone']);
        $this->addColumn('company_name', ['header' => __('Company Name'), 'index' => 'company_name']);
        $this->addColumn('enquiry_type', ['header' => __('Enquiry Type'), 'index' => 'enquiry_type']);
        $this->addColumn('message', ['header' => __('Message'), 'index' => 'message']);
        /*$this->addColumn(
            'stores',
            [
                'header' => __('Store Views'),
                'index' => 'stores',
                'type' => 'store',
                'store_all' => true,
                'store_view' => true,
                'renderer' => \Digital\Bookservice\Block\Adminhtml\Bookservice\Grid\Column\Renderer\Store::class,
            ]
        );*/
        return parent::_prepareColumns();
    }

    protected function _prepareMassaction()
    {
        $this->setMassactionIdField('entity_id');
        $this->getMassactionBlock()->setFormFieldName('bookservice_id');

        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('bookservice/*/massDelete'),
                'confirm' => __('Are you sure?'),
            ]
        );
        return $this;
    }

    /**
     * Row click url
     *
     * @param \Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
        return $this->getUrl('*/*/edit', ['bookservice_id' => $row->getId()]);
    }

    /**
     * Get grid url
     *
     * @return string
     */
    public function getGridUrl()
    {
        return $this->getUrl('*/*/grid', ['_current' => true]);
    }
}
