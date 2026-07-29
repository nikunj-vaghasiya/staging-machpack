define([
    'jquery',
    'Magento_Ui/js/form/element/single-checkbox',
    'Digital_Checkout/js/action/save-additional-fields'
], function ($,  SingleCheckbox, saveAction) {
    'use strict';

    return SingleCheckbox.extend({
        defaults: {
            valueMap: {
                'true': true,
                'false': false
            }
        },
        onUpdate: function (newValue) {
            this._super();
            if (this.initialChecked !== newValue) {
                saveAction();
                this.initialChecked = newValue;
            }
        }
    });
});