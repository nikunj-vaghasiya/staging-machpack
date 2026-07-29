/**
 * @api
 */
define([
    'jquery',
    'Magento_Ui/js/form/element/abstract',
    'Magento_Ui/js/lib/validation/validator',
    'Digital_Checkout/js/addrautocomplete',
    'uiRegistry'
], function ($, Abstract, validator, addrautocomplete, registry) {
    'use strict';

    return Abstract.extend({
        /**
         * {@inheritdoc}
         */
        initialize: function () {
            this._super();
            addrautocomplete.registerField(this.name.split('.').slice(0, -1).join('.'));

            return this;
        },

        showManualAddress: function() {
            var self = this;
            var fieldNames = ['country_id','region_id','city','postcode'];
            fieldNames.forEach(function(fieldName){
                var field = registry.get('checkout.steps.digi-billing-step.digi-billing.afterMethods.billing-address-form.form-fields.' + fieldName);
                /*field.value('');*/
                field.visible(true);
            });

            if($('fieldset[data-form="billing-new-address"] fieldset._hidden-street').length){
                /*$('fieldset[data-form="billing-new-address"] fieldset._hidden-street input[name="street[0]"]').val('').change();*/
                $('fieldset[data-form="billing-new-address"] fieldset._hidden-street').removeClass('_hidden-street');
            }

            self.setVisible(false);
        }
    });
});
