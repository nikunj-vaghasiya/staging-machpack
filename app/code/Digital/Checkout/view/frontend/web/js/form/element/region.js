/**
 * @api
 */
define([
    'jquery',
    'Magento_Ui/js/form/element/region',
], function ($, Region) {
    'use strict';

    return Region.extend({
        /**
         * {@inheritdoc}
         */
        initialize: function () {
            this._super();
            this.setVisible(false);

            return this;
        }
    });
});
