/**
 * IseMoody Shop Page – Modern JS
 * Handles: product reveal, hero parallax, filter sidebar toggle,
 * colour swatches, dual price range slider, Apply filters button.
 */
jQuery(document).ready(function ($) {

    /* =========================================================
       1. Reveal on Scroll (Staggered)
    ========================================================= */
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    $('ul.products li.product').each(function (i) {
        $(this).css('transition-delay', (i % 3) * 0.1 + 's');
        observer.observe(this);
    });

    /* =========================================================
       2. Parallax Hero (Magnetic Feel)
    ========================================================= */
    const heroContent = document.querySelector('.shop-hero__content');
    if (heroContent) {
        document.addEventListener('mousemove', (e) => {
            const x = (window.innerWidth - e.pageX * 2) / 100;
            const y = (window.innerHeight - e.pageY * 2) / 100;
            heroContent.style.transform = `translate(${x}px, ${y}px)`;
        });
    }

    /* =========================================================
       3. Add-to-Cart Toast Notification
    ========================================================= */
    $('body').on('added_to_cart', function (e, fragments, cart_hash, $button) {
        const productName = $button.closest('.product').find('.woocommerce-loop-product__title').text();
        showToast(productName || 'Item');
    });

    function showToast(name) {
        $('#shop-toast').remove();
        const toast = $(`<div id="shop-toast" style="position:fixed;bottom:30px;right:30px;background:#fff;padding:20px 30px;border-radius:12px;box-shadow:0 20px 50px rgba(0,0,0,0.15);transform:translateY(100px);opacity:0;transition:all 0.5s cubic-bezier(0.2,0.8,0.2,1);z-index:9999;display:flex;align-items:center;gap:15px;border-left:4px solid #bfa068;">
            <span style="font-family:'DM Sans',sans-serif;font-weight:500;color:#111;">${name} added to bag</span>
        </div>`);
        $('body').append(toast);
        setTimeout(() => toast.css({ transform: 'translateY(0)', opacity: '1' }), 10);
        setTimeout(() => {
            toast.css({ transform: 'translateY(100px)', opacity: '0' });
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    /* =========================================================
       4. Filter Sidebar – Mobile Toggle
    ========================================================= */
    const $sidebar = $('#shop-filters');
    const $toggleBtn = $('#shop-filters-toggle');
    const $closeBtn = $('#shop-filters-close');

    // Inject scrim into body (once)
    let $scrim = $('#shop-filters-scrim');
    if (!$scrim.length) {
        $scrim = $('<div id="shop-filters-scrim" class="shop-filters-scrim"></div>');
        $('body').append($scrim);
    }

    function openFilters() {
        $sidebar.addClass('is-open');
        $scrim.css('display', 'block');
        // Small delay so display:block is painted before opacity transition
        setTimeout(() => $scrim.addClass('is-visible'), 10);
        $toggleBtn.attr('aria-expanded', 'true');
        $('body').css('overflow', 'hidden');
    }

    function closeFilters() {
        $sidebar.removeClass('is-open');
        $scrim.removeClass('is-visible');
        $toggleBtn.attr('aria-expanded', 'false');
        $('body').css('overflow', '');
        // Hide scrim after transition
        setTimeout(() => {
            if (!$scrim.hasClass('is-visible')) {
                $scrim.css('display', 'none');
            }
        }, 350);
    }

    $toggleBtn.on('click', openFilters);
    $closeBtn.on('click', closeFilters);
    $scrim.on('click', closeFilters);

    // Close on Escape key
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') closeFilters();
    });

    /* =========================================================
       5. Colour Swatches – Multi-Select Toggle
       Clicking a swatch toggles .is-selected; multiple allowed.
    ========================================================= */
    $(document).on('click', '.shop-filters__swatch', function () {
        $(this).toggleClass('is-selected');
    });

    /* =========================================================
       6. Dual Price Range Slider
       Two <input type="range"> overlaid. JS keeps min ≤ max and
       updates the coloured fill track and the price display.
    ========================================================= */
    const $priceGroup = $('.shop-filters__group--price');

    if ($priceGroup.length) {
        const $minInput = $priceGroup.find('#shop-filter-price-min');
        const $maxInput = $priceGroup.find('#shop-filter-price-max');
        const $minDisplay = $('#shop-filter-price-min-display');
        const $maxDisplay = $('#shop-filter-price-max-display');
        const $trackFill = $priceGroup.find('.shop-filters__price-track-fill');

        const absMin = parseInt($minInput.attr('min'), 10);
        const absMax = parseInt($minInput.attr('max'), 10);
        const range = absMax - absMin;

        function updatePriceSlider() {
            let minVal = parseInt($minInput.val(), 10);
            let maxVal = parseInt($maxInput.val(), 10);

            // Prevent thumbs crossing (leave at least 1 unit gap)
            if (minVal >= maxVal) {
                if (this === $minInput[0]) {
                    minVal = maxVal - 1;
                    $minInput.val(minVal);
                } else {
                    maxVal = minVal + 1;
                    $maxInput.val(maxVal);
                }
            }

            // Update price display
            $minDisplay.text(minVal);
            $maxDisplay.text(maxVal);

            // Update coloured fill between thumbs
            const leftPct = ((minVal - absMin) / range) * 100;
            const rightPct = ((maxVal - absMin) / range) * 100;
            $trackFill.css({
                left: leftPct + '%',
                width: (rightPct - leftPct) + '%',
            });
        }

        $minInput.on('input', updatePriceSlider);
        $maxInput.on('input', updatePriceSlider);

        // Init the fill on page load
        updatePriceSlider.call($minInput[0]);
    }

    /* =========================================================
       7. Restore active state from URL on page load
       e.g. swatch buttons that match the current ?filter_color= param
    ========================================================= */
    (function restoreFromUrl() {
        const params = new URLSearchParams(window.location.search);

        // Mark selected swatches
        document.querySelectorAll('.shop-filters__swatch').forEach(btn => {
            const param = btn.dataset.filterParam;
            const slug = btn.dataset.termSlug;
            if (!param || !slug) return;
            const active = params.get(param) || '';
            const activeSlugs = active.split(',').map(s => s.trim()).filter(Boolean);
            if (activeSlugs.includes(slug)) {
                btn.classList.add('is-selected');
            }
        });

        // Checkboxes are already restored server-side (PHP checked($checked))
        // Price sliders are also restored server-side via PHP value="" attributes
    })();

    /* =========================================================
       8. Apply Filters Button
       Collects checked checkboxes + selected swatches + price range,
       builds URL query string, navigates.
    ========================================================= */
    $(document).on('click', '.shop-filters__apply', function () {
        const params = new URLSearchParams();

        // --- Collect checkboxes (grouped by data-filter-param) ---
        const checkboxMap = {};
        $('.shop-filters__checkbox input[type="checkbox"]:checked').each(function () {
            const param = $(this).data('filter-param');
            const value = $(this).val();
            if (!param || !value) return;
            if (!checkboxMap[param]) checkboxMap[param] = [];
            checkboxMap[param].push(value);
        });
        Object.keys(checkboxMap).forEach(param => {
            params.set(param, checkboxMap[param].join(','));
        });

        // --- Collect selected swatches (grouped by data-filter-param) ---
        const swatchMap = {};
        $('.shop-filters__swatch.is-selected').each(function () {
            const param = $(this).data('filter-param');
            const slug = $(this).data('term-slug');
            if (!param || !slug) return;
            if (!swatchMap[param]) swatchMap[param] = [];
            if (!swatchMap[param].includes(slug)) swatchMap[param].push(slug);
        });
        Object.keys(swatchMap).forEach(param => {
            params.set(param, swatchMap[param].join(','));
        });

        // --- Collect price range ---
        const $minInput = $('#shop-filter-price-min');
        const $maxInput = $('#shop-filter-price-max');
        if ($minInput.length && $maxInput.length) {
            const absMin = parseInt($minInput.attr('min'), 10);
            const absMax = parseInt($maxInput.attr('max'), 10);
            const minVal = parseInt($minInput.val(), 10);
            const maxVal = parseInt($maxInput.val(), 10);

            // Only include price params if they differ from the global bounds
            if (minVal > absMin) params.set('min_price', minVal);
            if (maxVal < absMax) params.set('max_price', maxVal);
        }

        // --- Build destination URL ---
        // Stay on the current page/category, just update query string
        const baseUrl = window.location.pathname;
        const queryString = params.toString();
        window.location.href = baseUrl + (queryString ? '?' + queryString : '');
    });

});
