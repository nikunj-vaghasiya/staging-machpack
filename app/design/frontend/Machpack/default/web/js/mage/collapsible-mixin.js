define([
    'jquery',
], function ($) {

    var hideProps = {},
        showProps = {};

    hideProps.height =  'hide';
    showProps.height =  'show';

    return function (widget) {

        $.widget('mage.collapsible', widget, {
            options: {
                scrollTo: false
            },

            _create: function () {
                this.storage = $.localStorage;
                this.icons = false;

                if (typeof this.options.icons === 'string') {
                this.options.icons = JSON.parse(this.options.icons);
                }

                this._processPanels();
                this._processState();
                this._refresh();

                if (this.options.icons.header && this.options.icons.activeHeader) {
                    this._createIcons();
                    this.icons = true;
                }

                this.element.on('dimensionsChanged', function (e) {
                    if (e.target && e.target.classList.contains('active')) {
                        this._scrollToTopIfNotVisible();
                    }
                }.bind(this));

                this._bind('click');
                this._trigger('created');
            },

            /**
             * @private
             */
            _scrollToTopIfNotVisible: function () {
                if (this._isElementOutOfViewport()) {
                    this.header[0].scrollTo({top: 0,behavior: 'smooth'});
                }
            },
        });

        return $.mage.collapsible;
    };
});