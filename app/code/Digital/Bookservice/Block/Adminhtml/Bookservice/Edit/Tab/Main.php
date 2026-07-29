<?php

namespace Digital\Bookservice\Block\Adminhtml\Bookservice\Edit\Tab;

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
        array $data = []
    ) {
        $this->_systemStore = $systemStore;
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
        $model = $this->_coreRegistry->registry('bookservice');
        /*
         * Checking if user have permissions to save information
         */

        if ($this->_isAllowedAction('Digital_Bookservice::save')) {
            $isElementDisabled = false;
            $isDisabled = false;
        } else {
            $isElementDisabled = true;
            $isDisabled = false;
        }

        /** @var \Magento\Framework\Data\Form $form */

        $form = $this->_formFactory->create();
        $form->setHtmlIdPrefix('bookservice_main_');
        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Bookservice Information')]);
        if ($model->getId()) {
            $fieldset->addField('bookservice_id', 'hidden', ['name' => 'bookservice_id']);
        }

        if ($model->getName()) {
            $fieldset->addField(
                'name',
                'label',
                [
                    'name' => 'name',
                    'label' => __('Name:'),
                    'title' => __('Name'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getEmail()) {
            $fieldset->addField(
                'email',
                'label',
                [
                    'name' => 'email',
                    'label' => __('Email:'),
                    'title' => __('Email'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getPhone()) {
            $fieldset->addField(
                'phone',
                'label',
                [
                    'name' => 'phone',
                    'label' => __('Phone:'),
                    'title' => __('Phone'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getCompanyName()) {
            $fieldset->addField(
                'company_name',
                'label',
                [
                    'name' => 'company_name',
                    'label' => __('Company Name:'),
                    'title' => __('Company Name'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getEnquiryType()) {
            $fieldset->addField(
                'enquiry_type',
                'label',
                [
                    'name' => 'enquiry_type',
                    'label' => __('Enquiry Type:'),
                    'title' => __('Enquiry Type'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }
        if ($model->getMessage()) {
            $fieldset->addField(
                'message',
                'label',
                [
                    'name' => 'message',
                    'label' => __('Message:'),
                    'title' => __('Message'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        $this->_eventManager->dispatch('adminhtml_bookservice_edit_tab_main_prepare_form', ['form' => $form]);

        $form->setValues($model->getData());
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
        return __('Bookservice Information');
    }

    /**
     * Prepare title for tab
     *
     * @return string
     */

    public function getTabTitle()
    {
        return __('Bookservice Information');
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
