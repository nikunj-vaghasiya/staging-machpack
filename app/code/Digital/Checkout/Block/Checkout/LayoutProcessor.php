<?php

namespace Digital\Checkout\Block\Checkout;

use Magento\Checkout\Helper\Data;
use Magento\Framework\App\ObjectManager;

class LayoutProcessor
{
    /**
     * @var \Magento\Customer\Model\AttributeMetadataDataProvider
     */
    private $attributeMetadataDataProvider;

    /**
     * @var \Magento\Ui\Component\Form\AttributeMapper
     */
    protected $attributeMapper;

    /**
     * @var AttributeMerger
     */
    protected $merger;

    /**
     * @var \Magento\Customer\Model\Options
     */
    private $options;

    /**
     * @var Data
     */
    private $checkoutDataHelper;

    /**
     * @param \Magento\Customer\Model\AttributeMetadataDataProvider $attributeMetadataDataProvider
     * @param \Magento\Ui\Component\Form\AttributeMapper $attributeMapper
     * @param AttributeMerger $merger
     */
    public function __construct(
        \Magento\Customer\Model\AttributeMetadataDataProvider $attributeMetadataDataProvider,
        \Magento\Ui\Component\Form\AttributeMapper $attributeMapper,
        \Magento\Checkout\Block\Checkout\AttributeMerger $merger,
        Data $checkoutDataHelper = null
    ) {
        $this->attributeMetadataDataProvider = $attributeMetadataDataProvider;
        $this->attributeMapper = $attributeMapper;
        $this->merger = $merger;
        $this->checkoutDataHelper = $checkoutDataHelper ?: \Magento\Framework\App\ObjectManager::getInstance()
            ->get(Data::class);
    }

    /**
     * @deprecated
     * @return \Magento\Customer\Model\Options
     */
    private function getOptions()
    {
        if (!is_object($this->options)) {
            $this->options = ObjectManager::getInstance()->get(\Magento\Customer\Model\Options::class);
        }
        return $this->options;
    }

    /**
     * @return array
     */
    private function getAddressAttributes()
    {
        /** @var \Magento\Eav\Api\Data\AttributeInterface[] $attributes */
        $attributes = $this->attributeMetadataDataProvider->loadAttributesCollection(
            'customer_address',
            'customer_register_address'
        );

        $elements = [];
        foreach ($attributes as $attribute) {
            $code = $attribute->getAttributeCode();
            if ($attribute->getIsUserDefined()) {
                continue;
            }
            $elements[$code] = $this->attributeMapper->map($attribute);
            if (isset($elements[$code]['label'])) {
                $label = $elements[$code]['label'];
                $elements[$code]['label'] = __($label);
            }
        }
        return $elements;
    }

    /**
     * Convert elements(like prefix and suffix) from inputs to selects when necessary
     *
     * @param array $elements address attributes
     * @param array $attributesToConvert fields and their callbacks
     * @return array
     */
    private function convertElementsToSelect($elements, $attributesToConvert)
    {
        $codes = array_keys($attributesToConvert);
        foreach (array_keys($elements) as $code) {
            if (!in_array($code, $codes)) {
                continue;
            }
            $options = call_user_func($attributesToConvert[$code]);
            if (!is_array($options)) {
                continue;
            }
            $elements[$code]['dataType'] = 'select';
            $elements[$code]['formElement'] = 'select';

            foreach ($options as $key => $value) {
                $elements[$code]['options'][] = [
                    'value' => $key,
                    'label' => $value,
                ];
            }
        }

        return $elements;
    }

    /**
     * Process js Layout of block
     *
     * @param array $jsLayout
     * @return array
     */
    public function process($jsLayout)
    {
        $attributesToConvert = [
            'prefix' => [$this->getOptions(), 'getNamePrefixOptions'],
            'suffix' => [$this->getOptions(), 'getNameSuffixOptions'],
        ];

        $elements = $this->getAddressAttributes();
        $elements = $this->convertElementsToSelect($elements, $attributesToConvert);
        // The following code is a workaround for custom address attributes
        if (isset($jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']
            ['payment']['children']
        )) {
            $jsLayout['components']['checkout']['children']['steps']['children']['digi-billing-step']['children']
            ['digi-billing']['children'] = $this->processNewStepsChildrenComponents(
                $jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']
                ['payment']['children'],
                $jsLayout['components']['checkout']['children']['steps']['children']['digi-billing-step']['children']
                ['digi-billing']['children'],
                $elements
            );
        }

        if (isset($jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']
            ['payment']['children']['payments-list']['children']
        )) {
            foreach ($jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']
                     ['payment']['children']['payments-list']['children'] as $key => $payment) {
                /* We removed the billing address form from the payment methods section */
                if(isset($payment['component'])) {
                    if(strpos($payment['component'], 'js/view/billing-address') !== false) {
                        unset($jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']
                        ['payment']['children']['payments-list']['children'][$key]);
                    }
                }
            }
        }

        if (isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']
            ['children']['shippingAddress']['children']['shipping-address-fieldset']['children'])) {
            $isAddressSearch = 'address_search';
            $customField0 = [
                /*'component' => 'Magento_Ui/js/form/element/abstract',*/
                'component' => 'Digital_Checkout/js/form/element/addressinput',
                'config' => [
                    'customScope' => 'shippingAddress.custom_attributes',
                    'customEntry' => null,
                    'template' => 'Digital_Checkout/form/custom-address-field',
                    'elementTmpl' => 'Digital_Checkout/form/element/address-input',
                ],
                'dataScope' => 'shippingAddress.custom_attributes' . '.' . $isAddressSearch,
                'label' => 'Address*',
                'provider' => 'checkoutProvider',
                'sortOrder' => 6,
                'validation' => [
                    'required-entry' => true,
                ],
                'options' => [],
                'filterBy' => null,
                'customEntry' => null,
                'visible' => true,
                'value' => '',
            ];

            /* Add custom class for two columns design */
            foreach(['firstname','lastname','company','telephone','country_id','city','postcode','region','region_id'] as $field) {
                if(isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field])) {
                    $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field]['additionalClasses'] = "two-col";
                }
            }
            /* Add custom class for two columns design */

            if(isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['street'])) {
                $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['street']['config']['additionalClasses'] = "street _hidden-street";
            }

            /* Update astrisk sign for required fields of shipping address form */
            foreach([
                'firstname' => 'First Name',
                'lastname' => 'Last Name',
                'company' => 'Company',
                'telephone' => 'Phone no.',
                'city' => 'Suburb',
                'postcode' => 'Postcode'
            ]  as $field => $fieldText) {
                if(isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field])) {
                    $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field]['label'] = __($fieldText);
                    if(isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field]['validation']['required-entry'])) {
                        if($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field]['validation']['required-entry'] == 1) {
                            $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field]['label'] = __($fieldText . '*');
                        }
                    }
                }
            }

            if(isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['street']['children']['0']['label'])) {
                $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['street']['children']['0']['label'] = __('Street Address');
                if(isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['street']['children']['0']['validation']['required-entry'])) {
                    if($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['street']['children']['0']['validation']['required-entry'] == 1) {
                        $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['street']['children']['0']['label'] = __('Street Address*');
                    }
                }
            }
            /* Update astrisk sign for required fields of shipping address form */

            if(isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['region_id']['component'])) {
                $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['region_id']['component'] = 'Digital_Checkout/js/form/element/region';
            }

            $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$isAddressSearch] = $customField0;

            foreach(['street','country_id','city','postcode','region','region_id'] as $field) {
                if(isset($jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field])) {
                    $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children'][$field]['visible'] = false;
                }
            }
        }

        return $jsLayout;
    }

    /**
     * Appends billing address form component to payment layout
     *
     * @param array $paymentLayout
     * @param array $elements
     *
     * @return array
     */
    private function processNewStepsChildrenComponents(
        array $paymentLayout,
        array $newStepsLayout,
        array $elements
    ) {
        if (!isset($paymentLayout['payments-list']['children'])) {
            $paymentLayout['payments-list']['children'] = [];
        }

        if (!isset($newStepsLayout['afterMethods']['children'])) {
            $newStepsLayout['afterMethods']['children'] = [];
        }

        $component['billing-address-form'] = $this->getBillingAddressComponent(
            'shared',
            $elements
        );

        if(isset($component['billing-address-form']['children']['form-fields']['children'])) {
            $isAddressSearch = 'address_search';
            $customField0 = [
                /*'component' => 'Magento_Ui/js/form/element/abstract',*/
                'component' => 'Digital_Checkout/js/form/element/biladdressinput',
                'config' => [
                    'customScope' => 'billingAddressshared.custom_attributes',
                    'customEntry' => null,
                    'template' => 'Digital_Checkout/form/custom-address-field',
                    'elementTmpl' => 'Digital_Checkout/form/element/address-input',
                ],
                'dataScope' => 'billingAddressshared.custom_attributes' . '.' . $isAddressSearch,
                'label' => 'Address*',
                'provider' => 'checkoutProvider',
                'sortOrder' => 69,
                'validation' => [
                    'required-entry' => true,
                ],
                'options' => [],
                'filterBy' => null,
                'customEntry' => null,
                'visible' => true,
                'value' => '',
            ];

            $component['billing-address-form']['children']['form-fields']['children'][$isAddressSearch] = $customField0;
        }

        if(isset($component['billing-address-form']['children']['form-fields']['children']['firstname']['sortOrder'])) {
            $component['billing-address-form']['children']['form-fields']['children']['firstname']['sortOrder'] = 1;
        }
        if(isset($component['billing-address-form']['children']['form-fields']['children']['lastname']['sortOrder'])) {
            $component['billing-address-form']['children']['form-fields']['children']['lastname']['sortOrder'] = 2;
        }
        if(isset($component['billing-address-form']['children']['form-fields']['children']['company']['sortOrder'])) {
            $component['billing-address-form']['children']['form-fields']['children']['company']['sortOrder'] = 3;
        }
        if(isset($component['billing-address-form']['children']['form-fields']['children']['telephone']['sortOrder'])) {
            $component['billing-address-form']['children']['form-fields']['children']['telephone']['sortOrder'] = 4;
        }
        if(isset($component['billing-address-form']['children']['form-fields']['children']['country_id']['sortOrder'])) {
            $component['billing-address-form']['children']['form-fields']['children']['country_id']['sortOrder'] = 80;
        }

        /* Add custom class for two columns design */
        foreach(['firstname','lastname','company','telephone','country_id','city','postcode','region','region_id'] as $field) {
            if(isset($component['billing-address-form']['children']['form-fields']['children'][$field])) {
                $component['billing-address-form']['children']['form-fields']['children'][$field]['additionalClasses'] = "two-col";
            }
        }
        /* Add custom class for two columns design */

        if(isset($component['billing-address-form']['children']['form-fields']['children']['street'])) {
            $component['billing-address-form']['children']['form-fields']['children']['street']['config']['additionalClasses'] = "street _hidden-street";
        }

        /* Update astrisk sign for required fields of billing address form */
        foreach([
            'firstname' => 'First Name',
            'lastname' => 'Last Name',
            'company' => 'Company',
            'telephone' => 'Phone no.',
            'city' => 'Suburb',
            'postcode' => 'Postcode'
        ]  as $field => $fieldText) {
            if(isset($component['billing-address-form']['children']['form-fields']['children'][$field])) {
                $component['billing-address-form']['children']['form-fields']['children'][$field]['label'] = __($fieldText);
                if(isset($component['billing-address-form']['children']['form-fields']['children'][$field]['validation']['required-entry'])) {
                    if($component['billing-address-form']['children']['form-fields']['children'][$field]['validation']['required-entry'] == 1) {
                        $component['billing-address-form']['children']['form-fields']['children'][$field]['label'] = __($fieldText . '*');
                    }
                }
            }
        }

        if(isset($component['billing-address-form']['children']['form-fields']['children']['street']['children']['0']['label'])) {
            $component['billing-address-form']['children']['form-fields']['children']['street']['children']['0']['label'] = __('Street Address');
            if(isset($component['billing-address-form']['children']['form-fields']['children']['street']['children']['0']['validation']['required-entry'])) {
                if($component['billing-address-form']['children']['form-fields']['children']['street']['children']['0']['validation']['required-entry'] == 1) {
                    $component['billing-address-form']['children']['form-fields']['children']['street']['children']['0']['label'] = __('Street Address*');
                }
            }
        }
        /* Update astrisk sign for required fields of billing address form */

        if(isset($component['billing-address-form']['children']['form-fields']['children']['region_id']['component'])) {
            $component['billing-address-form']['children']['form-fields']['children']['region_id']['component'] = 'Digital_Checkout/js/form/element/region';
        }

        foreach(['street','country_id','city','postcode','region','region_id'] as $field) {
            if(isset($component['billing-address-form']['children']['form-fields']['children'][$field])) {
                $component['billing-address-form']['children']['form-fields']['children'][$field]['visible'] = false;
            }
        }

        $newStepsLayout['afterMethods']['children'] = array_merge_recursive(
            $component,
            $newStepsLayout['afterMethods']['children']
        );

        return $newStepsLayout;
    }

    
    /**
     * Gets billing address component details
     *
     * @param string $paymentCode
     * @param array  $elements
     *
     * @return array
     */
    private function getBillingAddressComponent($paymentCode, $elements)
    {
        return [
            'component' => 'Magento_Checkout/js/view/billing-address',
            'displayArea' => 'billing-address-form-' . $paymentCode,
            'provider' => 'checkoutProvider',
            'deps' => 'checkoutProvider',
            'dataScopePrefix' => 'billingAddress' . $paymentCode,
            'billingAddressListProvider' => '${$.name}.billingAddressList',
            '__disableTmpl' => ['billingAddressListProvider' => false],
            'sortOrder' => 1,
            'children' => [
                'billingAddressList' => [
                    'component' => 'Magento_Checkout/js/view/billing-address/list',
                    'displayArea' => 'billing-address-list',
                    'template' => 'Magento_Checkout/billing-address/list'
                ],
                'form-fields' => [
                    'component' => 'uiComponent',
                    'displayArea' => 'additional-fieldsets',
                    'children' => $this->merger->merge(
                        $elements,
                        'checkoutProvider',
                        'billingAddress' . $paymentCode,
                        [
                            'country_id' => [
                                'sortOrder' => 115,
                            ],
                            'region' => [
                                'visible' => false,
                            ],
                            'region_id' => [
                                'component' => 'Magento_Ui/js/form/element/region',
                                'config' => [
                                    'template' => 'ui/form/field',
                                    'elementTmpl' => 'ui/form/element/select',
                                    'customEntry' => 'billingAddress' . $paymentCode . '.region',
                                ],
                                'validation' => [
                                    'required-entry' => true,
                                ],
                                'filterBy' => [
                                    'target' => '${ $.provider }:${ $.parentScope }.country_id',
                                    'field' => 'country_id',
                                ],
                            ],
                            'postcode' => [
                                'component' => 'Magento_Ui/js/form/element/post-code',
                                'validation' => [
                                    'required-entry' => true,
                                ],
                            ],
                            'company' => [
                                'validation' => [
                                    'min_text_length' => 0,
                                ],
                            ],
                            'fax' => [
                                'validation' => [
                                    'min_text_length' => 0,
                                ],
                            ],
                            'telephone' => [
                                'config' => [
                                    'tooltip' => [
                                        'description' => __('For delivery questions.'),
                                    ],
                                ],
                            ],
                        ]
                    ),
                ],
            ],
        ];
    }
}