<?php
namespace Digital\Service\Block\Adminhtml\Service;

/**
 * Adminhtml Service grid
 */
class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Digital\Service\Model\ResourceModel\Service\CollectionFactory
     */
    protected $_collectionFactory;

    /**
     * @var \Digital\Service\Model\Service
     */
    protected $_service;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Digital\Service\Model\Service $servicePage
     * @param \Digital\Service\Model\ResourceModel\Service\CollectionFactory $collectionFactory
     * @param \Magento\Core\Model\PageLayout\Config\Builder $pageLayoutBuilder
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Digital\Service\Model\Service $service,
        \Digital\Service\Model\Status $status,
        \Digital\Service\Model\ResourceModel\Service\CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->_collectionFactory = $collectionFactory;
        $this->_service = $service;
        $this->_status = $status;
        parent::__construct($context, $backendHelper, $data);
    }

    /**

     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('serviceGrid');
        $this->setDefaultSort('service_id');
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
        /* @var $collection \Digital\Service\Model\ResourceModel\Service\Collection */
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
        $this->addColumn('service_id', [
            'header' => __('ID'),
            'type' => 'number',
            'index' => 'service_id',
            'header_css_class' => 'col-id',
            'column_css_class' => 'col-id',
        ]);

        $this->addColumn(
            'name',
            [
                'header' => __('Name'),
                'index' => 'name',
            ]
        );

        /*$this->addColumn(
        'image',
        [
        'header' => __('Image'),
        'class' => 'xxx',
        'width' => '50px',
        'index' => 'image',
        'filter' => false,
        'renderer' => 'Digital\Service\Block\Adminhtml\Service\Helper\Renderer\Image',
        ]
        );*/

        $this->addColumn(
            'rank',
            [
                'header' => __('Rank'),
                'index' => 'rank',
            ]
        );
        /*$this->addColumn(
        'stores',
        [
        'header' => __('Store View'),
        'index' => 'stores',
        'type' => 'store',
        'store_all' => true,
        'store_view' => true,
        'renderer' => 'Digital\Service\Block\Adminhtml\Service\Grid\Column\Renderer\Store',
        'filter_condition_callback' => [$this, '_filterStoreCondition']
        ]
        ); */

        $this->addColumn(
            'status',
            [
                'header' => __('Status'),
                'index' => 'status',
                'type' => 'options',
                'options' => \Digital\Service\Model\Status::getOptionArray(),
            ]
        );

        $this->addColumn('created_at', [
            'header' => __('Created At'),
            'index' => 'created_at',
        ]);

        if (!$this->_isExport) {
            $this->addColumn(
                'action',
                [
                    'header' => __('Action'),
                    'type' => 'action',
                    'getter' => 'getId',
                    'actions' => [
                        [
                            'caption' => __('Edit'),
                            'url' => [
                                'base' => '*/*/edit',
                                'params' => ['store' => $this->getRequest()->getParam('store')],
                            ],
                            'field' => 'service_id',
                        ],
                    ],
                    'sortable' => false,
                    'filter' => false,
                    'header_css_class' => 'col-action',
                    'column_css_class' => 'col-action',
                ]
            );
        }

        /* $this->addExportType($this->getUrl('service//*//*exportCsv', ['_current' => true]),__('CSV'));
        $this->addExportType($this->getUrl('service/*//*exportExcel', ['_current' => true]),__('Excel'));*/

        /*return parent::_prepareColumns();*/
    }

    protected function _prepareMassaction()
    {

        $this->setMassactionIdField('service_id');
        $this->getMassactionBlock()->setFormFieldName('service');

        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('service/*/massDelete'),
                'confirm' => __('Are you sure?'),
            ]
        );

        $statuses = $this->_status->getOptionArray();

        $this->getMassactionBlock()->addItem(
            'status',
            [
                'label' => __('Change status'),
                'url' => $this->getUrl('service/*/massStatus', ['_current' => true]),
                'additional' => [
                    'visibility' => [
                        'name' => 'status',
                        'type' => 'select',
                        'class' => 'required-entry',
                        'label' => __('Status'),
                        'values' => $statuses,
                    ],
                ],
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
        return $this->getUrl('*/*/edit', ['service_id' => $row->getId()]);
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

    protected function _filterStoreCondition($collection, $column)
    {
        if (!$value = $column->getFilter()->getValue()) {
            return;
        }
        $this->getCollection()->addFieldToFilter('stores', ['finset' => $value]);
    }
}
