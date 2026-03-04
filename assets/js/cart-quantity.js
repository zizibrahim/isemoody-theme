/**
 * Cart page: quantity +/- buttons, scroll reveal, remove-item animation.
 * No dependencies, runs on DOMContentLoaded.
 */
(function () {
	'use strict';

	function initReveal() {
		var reveal = document.querySelectorAll('.cart-page__reveal, .cart-page__row--reveal');
		if (!reveal.length) return;
		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.1, rootMargin: '0px 0px -20px 0px' }
		);
		reveal.forEach(function (el) {
			var delay = el.getAttribute('data-index');
			if (delay !== null) el.style.transitionDelay = (parseInt(delay, 10) * 0.06) + 's';
			observer.observe(el);
		});
	}



	function init() {
		initReveal();


		document.body.addEventListener('click', function (e) {
			var btn = e.target;
			while (btn && btn !== document.body) {
				if (btn.classList && (btn.classList.contains('quantity__btn--minus') || btn.classList.contains('quantity__btn--plus'))) {
					break;
				}
				btn = btn.parentNode;
			}
			if (!btn || btn === document.body) return;

			var quantityDiv = btn.parentNode;
			while (quantityDiv && quantityDiv !== document.body) {
				if (quantityDiv.classList && quantityDiv.classList.contains('quantity')) {
					break;
				}
				quantityDiv = quantityDiv.parentNode;
			}
			if (!quantityDiv || quantityDiv === document.body) return;

			var input = quantityDiv.querySelector('input.qty');
			if (!input) return;

			e.preventDefault();
			e.stopPropagation();

			var val = parseFloat(input.value, 10) || 0;
			var min = parseFloat(input.getAttribute('min'), 10);
			var max = parseFloat(input.getAttribute('max'), 10);
			var step = parseFloat(input.getAttribute('step'), 10) || 1;
			if (isNaN(min)) min = 0;
			if (isNaN(max)) max = Infinity;

			if (btn.classList.contains('quantity__btn--minus')) {
				if (val <= min) return;
				val = Math.max(min, val - step);
			} else {
				if (val >= max) return;
				val = max < Infinity ? Math.min(max, val + step) : val + step;
			}

			input.value = val;
			btn.style.transform = 'scale(0.9)';
			setTimeout(function () { btn.style.transform = ''; }, 150);

			// Fire 'input' so the browser commits the new value before we submit
			try {
				input.dispatchEvent(new Event('input', { bubbles: true }));
			} catch (err) {
				var ev = document.createEvent('HTMLEvents');
				ev.initEvent('input', true, true);
				input.dispatchEvent(ev);
			}

			// Defer submit so the quantity is included in the POST (same-tick submit can miss programmatic value)
			var form = document.querySelector('.woocommerce-cart-form');
			if (form) {
				setTimeout(function () {
					form.submit();
				}, 50);
			}
			return;
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
