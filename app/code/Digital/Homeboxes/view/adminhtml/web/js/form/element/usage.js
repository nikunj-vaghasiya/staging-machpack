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
            var usage = this._super().initialValue;
             setTimeout(function () {
                var video_url = uiRegistry.get('index = video_url');
                var vimeo_url = uiRegistry.get('index= vimeo_url');
                var image = uiRegistry.get('index= image');
                var pimage = uiRegistry.get('index= preview_image');
                    if (usage == 0) {
                        video_url.hide();
                        vimeo_url.hide();
                        pimage.hide();
                        image.show();
                    } else if (usage == 1){
                        video_url.show();
                        pimage.show();
                        image.hide();
                        vimeo_url.hide();
                    }
                    else{
                        vimeo_url.show();
                        pimage.show();
                        image.hide();
                        video_url.hide();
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
                var vimeo_url = uiRegistry.get('index= vimeo_url');
                var image = uiRegistry.get('index= image');
                var pimage = uiRegistry.get('index= preview_image');
				console.log(value);
                    if (value == 0) {
                        video_url.hide();
                        vimeo_url.hide();
                        pimage.hide();
                        image.show();
                    } else if (value == 1){
                        video_url.show();
                        pimage.show();
                        image.hide();
                        vimeo_url.hide();
                    }
                    else{
                        vimeo_url.show();
                        pimage.show();
                        image.hide();
                        video_url.hide();
                    }
            }, 1);
            return this;
        }
    });
});