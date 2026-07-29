<?php
namespace Digital\Bookservice\Block\Adminhtml\Bookservice;

/**
 * Adminhtml Bookservice grid
 */
class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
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
     * @param \Digital\Bookservice\Model\Bookservice $bookservice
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

        $this->addColumn('name', ['header' => __('First Name'), 'index' => 'name']);
        $this->addColumn('email', ['header' => __('Email'), 'index' => 'email']);
        $this->addColumn('phone', ['header' => __('Phone'), 'index' => 'phone']);
        $this->addColumn('company_name', ['header' => __('Company Name'), 'index' => 'company_name']);
        $this->addColumn('enquiry_type', ['header' => __('Enquiry Type'), 'index' => 'enquiry_type']);
        $this->addColumn(
            'enquiry_type',
            [
                'header' => __('Enquiry Type'),
                'index' => 'enquiry_type',
                'type' => 'options',
                'options' => ['Book A Service' => 'Book A Service', 'Services & Parts' => 'Services & Parts']
            ]
        );
        $this->addColumn(
            'action',
            [
                'header' => __('View'),
                'type' => 'action',
                'getter' => 'getId',
                'actions' => [
                    [
                        'caption' => __('View'),
                        'url' => [
                            'base' => '*/*/edit',
                            'params' => ['store' => $this->getRequest()->getParam('store')],
                        ],
                        'field' => 'bookservice_id',
                    ],
                ],
                'sortable' => false,
                'filter' => false,
                'header_css_class' => 'col-action',
                'column_css_class' => 'col-action',
            ]
        );

        $this->addExportType($this->getUrl('bookservice/*/exportCsv', ['_current' => true]), __('CSV'));
        $this->addExportType($this->getUrl('bookservice/*/exportExcel', ['_current' => true]), __('Excel XML'));

        return parent::_prepareColumns();
    }

    protected function _prepareMassaction()
    {
        $this->setMassactionIdField('bookservice_id');
        $this->getMassactionBlock()->setFormFieldName('bookservice');

        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('bookservice/*/massDelete'),
                'confirm' => __('Are you sure you want to delete selected items?'),
            ]
        );
        return $this;
    }

    protected function _filterStoreCondition($collection, $column)
    {
        if (!$value = $column->getFilter()->getValue()) {
            return;
        }

        $this->getCollection()->addFieldToFilter('stores', ['finset' => $value]);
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
