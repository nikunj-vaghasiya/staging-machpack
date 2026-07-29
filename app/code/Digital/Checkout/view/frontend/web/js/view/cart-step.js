define([
    'ko',
    'uiComponent',
    'underscore',
    'Magento_Checkout/js/model/step-navigator',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/model/totals',
    'Magento_Catalog/js/price-utils',
    'mage/url',
    'mage/translate'
], function (ko, Component, _, stepNavigator, quote, totals, priceUtils, url, $t) {
    'use strict';

    var useQty = window.checkoutConfig.useQty;

    /**
     * mystep - is the name of the component's .html template,
     * Webkul_CheckoutCustomSteps  - is the name of your module directory.
     */
    return Component.extend({
        defaults: {
            template: 'Digital_Checkout/view/cart-step'
        },

        // add here your logic to display step,
        isVisible: ko.observable(true),

        getSubTotal: function(){
            var priceFormat = {
                decimalSymbol: '.',
                groupLength: 3,
                groupSymbol: ",",
                integerRequired: false,
                pattern: "$%s",
                precision: 2,
                requiredPrecision: 2
            };
            if (totals.totals()) {
                /*var subtotal = parseFloat(totals.totals()['subtotal']);*/
                var subtotal = parseFloat(totals.totals()['grand_total']);
                return priceUtils.formatPrice(subtotal, priceFormat);
                /*return ;*/
            }
        },

        /**
         * Returns cart items qty
         *
         * @returns {Number}
         */
        getItemsQty: function () {
            return parseFloat(totals.totals()['items_qty']);
        },

        /**
         * Returns count of cart line items
         *
         * @returns {Number}
         */
        getCartLineItemsCount: function () {
            return parseInt(totals.getItems()().length, 10);
        },

        /**
         * Returns shopping cart items summary (includes config settings)
         *
         * @returns {Number}
         */
        getCartItemsCount: function () {
            return useQty ? this.getItemsQty() : this.getCartLineItemsCount();
        },


        /**
         * @returns {*}
         */
        initialize: function () {
            this._super();

            // register your step
            stepNavigator.registerStep(
                // step code will be used as step content id in the component template
                'cart',
                // step alias
                null,
                // step title value
                'Cart',
                // observable property with logic when display step or hide step
                this.isVisible,

                _.bind(this.navigate, this),

                /**
                 * sort order value
                 * 'sort order value' < 10: step displays before shipping step;
                 * 10 < 'sort order value' < 20 : step displays between shipping and payment step
                 * 'sort order value' > 20 : step displays after payment step
                 */
                this.sortOrder
            );

            var self = this;
            setTimeout(function(){
                if(self.isVisible()) {
                    self.navigateToNextStep()
                }
            },5000)
            return this;
        },

        /**
         * The navigate() method is responsible for navigation between checkout steps
         * during checkout. You can add custom logic, for example some conditions
         * for switching to your custom step
         * When the user navigates to the custom step via url anchor or back button we_must show step manually here
         */
        navigate: function (step) {
            step && step.isVisible(true);
        },

        navigateTo: function () {
            return stepNavigator.navigateTo("cart-step");
        },

        isProcessed: function () {
            return stepNavigator.isProcessed("cart-step");
        },

        /**
         * @returns void
         */
        navigateToNextStep: function () {
            stepNavigator.next();
        },

        getCartUrl: function() {
            return url.build('checkout/cart');
        },

        navigateToCart: function () {
            /*window.location = this.getCartUrl();*/
            return true;
            /*return stepNavigator.navigateTo("cart-step");*/
        },

    });
});