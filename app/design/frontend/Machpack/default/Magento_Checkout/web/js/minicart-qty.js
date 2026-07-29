define(['jquery', 'domReady!'], function ($) {
    'use strict';

    function bindButtons() {
        // Use event delegation — minicart DOM re-renders on qty change
        $(document).off('click.minicartQty').on(
            'click.minicartQty',
            '.minicart-items .decrement_qty, .minicart-items .increment_qty',
            function () {
                var action  = $(this).hasClass('increment_qty') ? '+' : '-';
                var $input  = $(this).siblings('input[data-role="cart-item-qty"]');

                if (!$input.length) return;

                var current   = parseFloat($input.val()) || 0;
                var cartonQty = parseFloat($input.data('carton-qty')) || 1;
                var newVal    = action === '+' ? current + cartonQty : Math.max(0, current - cartonQty);

                // Update value and fire Knockout's change detection
                $input.val(newVal)
                      .trigger('change')
                      .trigger('input')
                      .trigger('keyup');
            }
        );
    }

    // Re-bind after minicart re-renders
    $(document).on('ajax:updateCartItemQty contentUpdated', bindButtons);
    bindButtons();
});