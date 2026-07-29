define(
    [
        'jquery',
        'ko',
        'uiComponent',
        'underscore',
        'Magento_Checkout/js/model/quote',
        'Magento_Checkout/js/model/step-navigator',
        'Magento_Checkout/js/action/get-payment-information',
        'Magento_Checkout/js/model/checkout-data-resolver',
        'mage/translate'
    ],
    function (
        $,
        ko,
        Component,
        _,
        quote,
        stepNavigator,
        getPaymentInformation,
        checkoutDataResolver,
        $t
    ) {
        'use strict';

        return Component.extend({
            defaults: {
                template: 'Digital_Checkout/view/billing-step'
            },

            //add here your logic to display step,
            isVisible: ko.observable(quote.isVirtual()),
            isVirtual: quote.isVirtual(),
            isContinueStepAllowed: ko.observable(quote.billingAddress() != null),

            /**
             *
             * @returns {*}
             */
            initialize: function () {
                this._super();
                /*checkoutDataResolver.resolveBillingAddress();*/
                quote.billingAddress.subscribe(function (address) {
                    this.isContinueStepAllowed(address !== null);
                }, this);
                stepNavigator.registerStep(
                    'billing-step',
                    'billing-step',
                    $t('Billing'),
                    this.isVisible, _.bind(this.navigate, this),
                    11
                );
                /*setTimeout(function() {
                    $(".checkout-billing-address .billing-address-form select[name='country_id']").hide();
                    $(".checkout-billing-address .billing-address-form select[name='region_id']").hide();
                    $(".checkout-billing-address .billing-address-form input[name='city']").hide();
                    $(".checkout-billing-address .billing-address-form input[name='postcode']").hide();
                }, 2000);*/

            },

            /**
             * The navigate() method is responsible for navigation between checkout step
             * during checkout. You can add custom logic, for example some conditions
             * for switching to your custom step
             */
            navigate: function () {
                var self = this;
                if (!self.hasShippingMethod()) {
                    this.isVisible(false);
                    stepNavigator.setHash('shipping');
                } else {
                    getPaymentInformation().done(function () {
                        self.isVisible(true);
                    });
                }
            },

            navigateTo: function () {
                return stepNavigator.navigateTo("billing-step");
            },

            hasShippingMethod: function () {
                return window.checkoutConfig.selectedShippingMethod !== null;
            },

            isProcessed: function () {
                return stepNavigator.isProcessed("billing-step");
            },

            /**
            * @returns void
            */
            navigateToNextStep: function () {
                stepNavigator.next();
            },

            custSelectedBillingAddress: function () {
                return quote.billingAddress();
            },

            isVisibleBillingAddress: function () {
                return quote.billingAddress() && stepNavigator.isProcessed("billing-step");
            }
        });
    }
);