jQuery(document).ready(function ($) {
    // 1. Inputs Focus Animation
    $('.form-row input, .form-row textarea').on('focus', function () {
        $(this).closest('.form-row').addClass('is-focused');
    }).on('blur', function () {
        if ($(this).val() === '') {
            $(this).closest('.form-row').removeClass('is-focused');
        }
    });

    // Check initial state
    $('.form-row input, .form-row textarea').each(function () {
        if ($(this).val() !== '') {
            $(this).closest('.form-row').addClass('is-focused');
        }
    });

    // 2. Smooth Scroll to Payment
    $('body').on('updated_checkout', function () {
        // Re-run animations or listeners if checkout updates via AJAX
        initMicroInteractions();
    });

    function initMicroInteractions() {
        // Payment Method Selection Animation
        $('.wc_payment_method').on('click', function () {
            $('.wc_payment_method').removeClass('selected-method');
            $(this).addClass('selected-method');

            // Nice shake or highlight effect can go here
        });

        // Add class to selected on load
        $('input[name="payment_method"]:checked').closest('.wc_payment_method').addClass('selected-method');
    }

    initMicroInteractions();

    // 3. Page Load Animation (Simple Fade-Up)
    const elements = $('.checkout-section-modern, .order-summary-card');
    elements.css({ opacity: 0, transform: 'translateY(20px)' });

    elements.each(function (i) {
        $(this).delay(100 * i).animate({
            opacity: 1,
            transform: 'translateY(0)'
        }, {
            duration: 600,
            step: function (now, fx) {
                if (fx.prop === 'transform') {
                    // jquery animate doesn't handle transform well natively without plugin, 
                    // so we might fallback to CSS transition addition
                    $(this).css('transform', 'translateY(' + (20 - 20 * fx.pos) + 'px)');
                }
            },
            complete: function () {
                $(this).css('transform', ''); // clear inline transform
            }
        });
    });

    // 4. Update Place Order Button with Total
    function updatePlaceOrderButton() {
        // Try to get total from the review order table
        var total = $('.order-total .woocommerce-Price-amount').last().text();
        if (total) {
            // Update button text using html to preserve entities
            $('#place_order').html('Payer maintenant &mdash; ' + total);
        }
    }

    $('body').on('updated_checkout', function () {
        updatePlaceOrderButton();
        initMicroInteractions();
    });

    // Run once on load if total is already present
    // Delay slightly to ensure table is rendered
    setTimeout(updatePlaceOrderButton, 500);

    // 5. Order Received Success Animation
    if ($('.woocommerce-order').length) {
        // Fade in the order card
        $('.woocommerce-order').css({ opacity: 0, transform: 'scale(0.95)' });
        $('.woocommerce-order').animate({
            opacity: 1
        }, {
            duration: 800,
            step: function (now, fx) {
                if (fx.prop === 'opacity') {
                    // Manual scale step since jquery animate transform is tricky without plugin
                    var scale = 0.95 + (0.05 * now); // goes to 1.0 as opacity goes to 1
                    $('.woocommerce-order').css('transform', 'scale(' + scale + ')');
                }
            },
            complete: function () {
                $('.woocommerce-order').css('transform', 'scale(1)');
            }
        });
    }
});
