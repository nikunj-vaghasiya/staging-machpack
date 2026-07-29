define([
    'jquery',
    'underscore',
    'uiRegistry',
    'Magento_Ui/js/form/element/select'
], function ($, _, uiRegistry, select) {
    'use strict';
    return select.extend({
        initialize: function (){
             this._super();
            var type = this._super().initialValue;
             setTimeout(function () {
                var video_url = uiRegistry.get('index = video_url');
                var image = uiRegistry.get('index= pdf_file');
                    if (type == 0) {
                        video_url.hide();
                        image.show();
                    } else{
                        video_url.show();
                        image.hide();
                    }

            }, 1000);
            return this;
        },

        /**
         * On value change handler.
         *
         * @param {String} value
         */
        onUpdate: function (value) {

            this.fieldDepend(value);
            return this._super();
        },

        /**
         * Update field dependency
         *
         * @param {String} value
         */
        fieldDepend: function (value) {
            setTimeout(function () {
                var video_url = uiRegistry.get('index = video_url');
                var image = uiRegistry.get('index= pdf_file');
                console.log(value);
                    if (value == 0) {
                       video_url.hide();
                        image.show();
                    } else {
                        video_url.show();
                        image.hide();
                    }
            }, 1);
            return this;
        }
    });
});