define(
    [
        'jquery',
        'ko',
        'uiComponent',
        'Magento_Checkout/js/model/step-navigator',
        'Magento_Ui/js/modal/alert'
    ],
    function(
        $,
        ko,
        Component,
        stepNavigator,
        alert
    ) {
        'use strict';

        return Component.extend({

            isVisible: function () {
                return stepNavigator.isProcessed('billing-step');
            },
            initialize: function () {
                $(function() {
                    $('body').on("click", '#place-order-trigger', function () {
                        var errorMessage = '';
                        if($(".payment-method._active").length > 0) {
                            $(".payment-method._active").find('.action.primary.checkout').trigger( 'click' );
                        } else {
                            errorMessage = $.mage.__('No payment method selected');
                            alert({ content: errorMessage });

                            return false;
                        }
                    });
                    var timer = setInterval(function(){
                        if($('input[name="payment[method]"]').length > 0) {
                            clearInterval(timer);
                            $('input[name="payment[method]"]').change(function(){
                                if($(this).val() == 'paypal_express') {
                                    $('#place-order-trigger-wrapper').hide();
                                    if($('#paypal-express-in-context-button').parents('.payment-method').hasClass('_active')) {
                                        $('#paypal-express-in-context-button').show();
                                    }
                                } else {
                                    if(!$('#place-order-trigger-wrapper').is(':visible')){
                                        $('#place-order-trigger-wrapper').show();
                                    }
                                    if(!$('#paypal-express-in-context-button').parents('.payment-method').hasClass('_active')) {
                                        $('#paypal-express-in-context-button').hide();
                                    }
                                }
                            });

                            if($('.payment-method._active #paypal_express').length > 0) {
                                $('.payment-method._active #paypal_express').trigger('change');
                            }
                        }
                    },1000);
                });
                var self = this;
                this._super();
            }
        });
    }
);