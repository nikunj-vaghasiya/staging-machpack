<?php
namespace Digital\Service\Block\Adminhtml\Service\Edit\Tab;

/**
 * Cms page edit form main tab
 */
class Main extends \Magento\Backend\Block\Widget\Form\Generic implements \Magento\Backend\Block\Widget\Tab\TabInterface
{
    /**
     * @var \Magento\Store\Model\System\Store
     */
    protected $_systemStore;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Framework\Data\FormFactory $formFactory
     * @param \Magento\Store\Model\System\Store $systemStore
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Data\FormFactory $formFactory,
        \Magento\Store\Model\System\Store $systemStore,
        \Digital\Service\Model\Status $status,
        array $data = []
    ) {
        $this->_systemStore = $systemStore;
        $this->_status = $status;
        parent::__construct($context, $registry, $formFactory, $data);
    }

    /**
     * Prepare form
     *
     * @return $this
     */
    protected function _prepareForm()
    {
        /* @var $model \Magento\Cms\Model\Page */
        $model = $this->_coreRegistry->registry('service');

        /*
         * Checking if user have permissions to save information
         */

        $isElementDisabled = false;

        /** @var \Magento\Framework\Data\Form $form */
        $form = $this->_formFactory->create();

        $form->setHtmlIdPrefix('service_main_');

        $htmlIdPrefix = $form->getHtmlIdPrefix();

        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Explore Information')]);

        if ($model->getId()) {
            $fieldset->addField('service_id', 'hidden', ['name' => 'service_id']);
        }

        $fieldset->addField(
            'name',
            'text',
            [
                'name' => 'name',
                'label' => __('Name'),
                'title' => __('Name'),
                'required' => true,
                'disabled' => $isElementDisabled,
            ]
        );

        $fieldset->addField(
            'link',
            'text',
            [
                'name' => 'link',
                'label' => __('Link'),
                'title' => __('Link'),
                'required' => false,
                'note' => ('Add URL like http://www.example.com'),
                'disabled' => $isElementDisabled,
            ]
        );

        /*$fieldset->addField(
        'select_image_svg',
        'select',
        [
        'name' => 'select_image_svg',
        'label' => __('Select Icon'),
        'title' => __('Select Icon'),
        'required' => true,
        'disabled' => $isElementDisabled,
        'note'    => "Mode of Icon Input <br/> e.g (if image selected then it shows on Home Page)",
        'values'    =>   [
        ["value" => 0,"label" => __("Image")],
        ["value" => 1,"label" => __("SVG")],
        ]
        ]
        );

        $fieldset->addField(
        'svg_text',
        'textarea',
        [
        'name' => 'svg_text',
        'label' => __('Svg Code'),
        'title' => __('Svg Code'),
        'required' => false,
        'disabled' => $isElementDisabled
        ]
        );*/

        /* @codingStandardsIgnoreStart */
        $fieldset->addField(
            'image',
            'image',
            [
                'name' => 'image',
                'label' => __('Image'),
                'title' => __('Image'),
                'required' => true,
                'class' => 'required-entry',
                'note' => 'Allow image type: jpg, jpeg, png.<br/>
                <strong>Image Dimension:</strong> W65px * H65px',
                'disabled' => $isElementDisabled,

            ]
        )->setAfterElementHtml("<script type=\"text/javascript\">require([\"jquery\"], function($){if(jQuery('input#service_main_image').siblings().attr('data-ui-id') != 'service-edit-tab-main-fieldset-element-file-image-link'){jQuery('input#service_main_image').addClass('required-entry');}});</script>");
        /* @codingStandardsIgnoreEnd */

        $fieldset->addField(
            'short_description',
            'text',
            [
                'name' => 'short_description',
                'label' => __('Short Description'),
                'title' => __('Short Description'),
                'required' => true,
                'maxlength' => 255,
                'disabled' => $isElementDisabled,
            ]
        );

        /*if (!$this->_storeManager->isSingleStoreMode()) {
        $field = $fieldset->addField(
        'stores',
        'multiselect',
        [
        'name' => 'stores[]',
        'label' => __('Store View'),
        'title' => __('Store View'),
        'required' => true,
        'values' => $this->_systemStore->getStoreValuesForForm(false, true),
        'disabled' => $isElementDisabled
        ]
        );
        $renderer = $this->getLayout()->createBlock(
        'Magento\Backend\Block\Store\Switcher\Form\Renderer\Fieldset\Element'
        );
        $field->setRenderer($renderer);
        } else {
        $fieldset->addField(
        'stores',
        'hidden',
        ['name' => 'stores[]', 'value' => $this->_storeManager->getStore(true)->getId()]
        );
        $model->setStores($this->_storeManager->getStore(true)->getId());
        }
         */
        $fieldset->addField(
            'rank',
            'text',
            [
                'name' => 'rank',
                'label' => __('Rank'),
                'title' => __('Rank'),
                'required' => false,
                'disabled' => $isElementDisabled,
            ]
        );

        $fieldset->addField(
            'status',
            'select',
            [
                'label' => __('Status'),
                'title' => __('status'),
                'name' => 'status',
                'required' => true,
                'options' => $this->_status->getOptionArray(),
                'disabled' => $isElementDisabled,
            ]
        );

        $this->_eventManager->dispatch('adminhtml_service_edit_tab_main_prepare_form', ['form' => $form]);

        $form->setValues($model->getData());

        $this->setChild(
            'form_after',
            $this->getLayout()->createBlock(
                \Magento\Backend\Block\Widget\Form\Element\Dependence::class
            )->addFieldMap("{$htmlIdPrefix}svg_text", 'svg_text')
                ->addFieldMap("{$htmlIdPrefix}select_image_svg", 'select_image_svg')
                ->addFieldMap("{$htmlIdPrefix}image", 'image')
                ->addFieldDependence('svg_text', 'select_image_svg', '1')
                ->addFieldDependence('image', 'select_image_svg', '0')
        );

        $this->setForm($form);

        return parent::_prepareForm();
    }

    /**
     * Prepare label for tab
     *
     * @return string
     */
    public function getTabLabel()
    {
        return __('Explore Information');
    }

    /**
     * Prepare title for tab
     *
     * @return string
     */
    public function getTabTitle()
    {
        return __('Explore Information');
    }

    /**
     * @inheritdoc
     */
    public function canShowTab()
    {
        return true;
    }

    /**
     * @inheritdoc
     */
    public function isHidden()
    {
        return false;
    }

    /**
     * Check permission for passed action
     *
     * @param string $resourceId
     * @return bool
     */
    protected function _isAllowedAction($resourceId)
    {
        return $this->_authorization->isAllowed($resourceId);
    }
}
