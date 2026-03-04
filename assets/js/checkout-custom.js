(function ($) {
    'use strict';

    // Keep floating labels in sync so default/placeholder never mixes with entered values
    function syncCheckoutFloatingLabels() {
        $('.woocommerce-checkout .form-row').each(function () {
            var $row = $(this);
            var $input = $row.find('input.input-text, input[type="email"], input[type="tel"], input[type="text"]');
            var $select = $row.find('select');
            if ($input.length) {
                $row.toggleClass('has-value', $input.val().trim() !== '');
            } else if ($select.length) {
                var val = $select.val();
                $row.toggleClass('has-value', val !== null && val !== undefined && (val + '').trim() !== '');
            }
        });
    }
    syncCheckoutFloatingLabels();
    $(document.body).on('input change', '.woocommerce-checkout .form-row input, .woocommerce-checkout .form-row select', function () {
        var $row = $(this).closest('.form-row');
        var $el = $(this);
        var val = $el.val();
        var hasVal = val !== null && val !== undefined && (val + '').trim() !== '';
        $row.toggleClass('has-value', hasVal);
    });
    $(document.body).on('updated_checkout', syncCheckoutFloatingLabels);

    // Scroll to Order Summary when "Continue to Shipping" is clicked
    $(document).on('click', '#checkout-scroll-to-review', function () {
        var $review = $('#order_review_heading, #order_review').first();
        if ($review.length) {
            $('html, body').animate({ scrollTop: $review.offset().top - 24 }, 400);
        }
    });

    // Remove duplicate coupon blocks: keep only the first one (in Order Summary)
    function removeDuplicateCoupons() {
        var $wrappers = $('.checkout-coupon-in-order-summary');
        if ($wrappers.length <= 1) {
            // Also remove any coupon block outside our wrapper (e.g. from before_checkout_form)
            $('.woocommerce-form-coupon-toggle, .checkout-coupon-toggle').each(function () {
                var $toggle = $(this);
                if ($toggle.closest('.checkout-coupon-in-order-summary').length) return;
                var $form = $toggle.nextAll('.checkout_coupon, .woocommerce-form-coupon, form#woocommerce-checkout-form-coupon').first();
                $toggle.add($form).remove();
            });
            return;
        }
        // Keep only the first wrapper; remove the rest
        $wrappers.slice(1).remove();
        // Remove any coupon toggle+form outside the wrapper
        $('.woocommerce-form-coupon-toggle, .checkout-coupon-toggle').each(function () {
            var $toggle = $(this);
            if ($toggle.closest('.checkout-coupon-in-order-summary').length) return;
            var $form = $toggle.nextAll('.checkout_coupon, .woocommerce-form-coupon, form#woocommerce-checkout-form-coupon').first();
            $toggle.add($form).remove();
        });
    }
    removeDuplicateCoupons();
    $(document.body).on('updated_checkout', removeDuplicateCoupons);

    // Coupon toggle: target only the form inside our wrapper so one block works
    function syncCouponToggle() {
        var $form = $('.checkout-coupon-in-order-summary .checkout_coupon, .checkout-coupon-in-order-summary form#woocommerce-checkout-form-coupon');
        var expanded = $form.length && $form.is(':visible');
        $('.checkout-coupon-in-order-summary .checkout-coupon-toggle__btn').attr('aria-expanded', expanded).toggleClass('is-open', expanded);
    }
    $(document.body).on('click', '.checkout-coupon-in-order-summary .checkout-coupon-toggle__btn, .checkout-coupon-in-order-summary .showcoupon', function (e) {
        e.preventDefault();
        var $form = $('.checkout-coupon-in-order-summary .checkout_coupon').first();
        if ($form.length) {
            $form.slideToggle(200, syncCouponToggle);
        }
    });
    $(document.body).on('updated_checkout', syncCouponToggle);
    syncCouponToggle();

    // Apply coupon via AJAX so checkout does not redirect
    $(document.body).on('submit', '.checkout-coupon-in-order-summary form.checkout_coupon, .checkout-coupon-in-order-summary form#woocommerce-checkout-form-coupon', function (e) {
        e.preventDefault();
        var $form = $(this);
        var code = $form.find('input[name="coupon_code"]').val();
        var $btn = $form.find('button[name="apply_coupon"], input[name="apply_coupon"]');
        if (typeof isemoody_checkout === 'undefined' || !isemoody_checkout.ajax_url) return;
        if (!code || !code.trim()) return;
        $btn.prop('disabled', true);
        $.post(isemoody_checkout.ajax_url, {
            action: 'isemoody_apply_checkout_coupon',
            nonce: isemoody_checkout.apply_coupon_nonce,
            coupon_code: code.trim()
        }).done(function (res) {
            if (res.success && res.data && res.data.message) {
                $form.find('input[name="coupon_code"]').val('');
                $(document.body).trigger('update_checkout');
                if (typeof wc_add_notice === 'function') {
                    wc_add_notice(res.data.message, 'success');
                }
            } else if (res && res.data && res.data.message && typeof wc_add_notice === 'function') {
                wc_add_notice(res.data.message, 'error');
                $(document.body).trigger('update_checkout');
            }
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) ? xhr.responseJSON.data.message : 'Request failed.';
            if (typeof wc_add_notice === 'function') {
                wc_add_notice(msg, 'error');
            }
        }).always(function () {
            $btn.prop('disabled', false);
        });
        return false;
    });
})(jQuery);
