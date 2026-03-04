/**
 * IseMoody Theme - Main JavaScript
 */
(function () {
	'use strict';

	const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Preloader runs via inline script in header.php for early execution

	// Smooth scroll for anchor links
	document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
		const href = anchor.getAttribute('href');
		if (href === '#' || !href) return;
		const target = document.querySelector(href);
		if (target) {
			anchor.addEventListener('click', function (e) {
				e.preventDefault();
				target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		}
	});

	// Cursor trail - expanding rings on mouse move (throttled). Paused during scroll for perf.
	const cursorTrail = document.getElementById('cursor-trail');
	if (cursorTrail && !prefersReducedMotion) {
		let lastTrail = 0;
		let scrollActiveUntil = 0;
		window.addEventListener('scroll', function () {
			scrollActiveUntil = Date.now() + (document.body.classList.contains('home') ? 280 : 180);
		}, { passive: true });
		document.addEventListener('mousemove', function (e) {
			if (Date.now() < scrollActiveUntil) return;
			const now = Date.now();
			if (now - lastTrail < 60) return;
			lastTrail = now;
			const ring = document.createElement('div');
			ring.className = 'cursor-trail__dot';
			ring.style.left = e.clientX + 'px';
			ring.style.top = e.clientY + 'px';
			cursorTrail.appendChild(ring);
			setTimeout(function () { ring.remove(); }, 850);
		}, { passive: true });
	}

	// Magnetic button effect - subtle scale 1.03
	document.querySelectorAll('.magnetic-btn').forEach(function (btn) {
		if (prefersReducedMotion) return;
		const isHero = btn.classList.contains('hero__button');
		const lift = isHero ? '-3px' : '-2px';
		const scale = 'scale(1.03)';
		btn.addEventListener('mousemove', function (e) {
			const rect = btn.getBoundingClientRect();
			const x = e.clientX - rect.left - rect.width / 2;
			const y = e.clientY - rect.top - rect.height / 2;
			const moveX = Math.min(Math.max(x * 0.2, -8), 8);
			const moveY = Math.min(Math.max(y * 0.2, -8), 8);
			btn.style.transform = 'translate(' + moveX + 'px, ' + moveY + 'px) translateY(' + lift + ') ' + scale;
		});
		btn.addEventListener('mouseleave', function () {
			btn.style.transform = '';
		});
	});

	// Mobile menu toggle
	const menuToggle = document.querySelector('.menu-toggle');
	const primaryNav = document.querySelector('.primary-navigation');

	if (menuToggle && primaryNav) {
		menuToggle.addEventListener('click', function () {
			const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
			menuToggle.setAttribute('aria-expanded', !expanded);
			primaryNav.classList.toggle('toggled');
		});
	}

	// Header scroll effect - shadow + Apple-style hide on scroll down
	const siteHeader = document.querySelector('.site-header');
	if (siteHeader && !prefersReducedMotion) {
		let lastScrollY = window.scrollY;
		let ticking = false;
		function checkScroll() {
			const scrollY = window.scrollY;
			if (scrollY > 40) {
				siteHeader.classList.add('scrolled');
				if (scrollY > lastScrollY && scrollY > 120) {
					siteHeader.classList.add('header-hidden');
				} else {
					siteHeader.classList.remove('header-hidden');
				}
			} else {
				siteHeader.classList.remove('scrolled', 'header-hidden');
			}
			lastScrollY = scrollY;
			ticking = false;
		}
		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				requestAnimationFrame(checkScroll);
			}
		}, { passive: true });
		checkScroll();
	} else if (siteHeader) {
		let headerTicking = false;
		window.addEventListener('scroll', function () {
			if (headerTicking) return;
			headerTicking = true;
			requestAnimationFrame(function () {
				siteHeader.classList.toggle('scrolled', window.scrollY > 40);
				headerTicking = false;
			});
		}, { passive: true });
	}

	// Parallax for shop-hero and category-hero
	document.querySelectorAll('[data-parallax-section] [data-parallax-bg]').forEach(function (bg) {
		if (prefersReducedMotion) return;
		let ticking = false;
		window.addEventListener('scroll', function () {
			if (ticking) return;
			ticking = true;
			requestAnimationFrame(function () {
				const y = window.scrollY * 0.35;
				bg.style.transform = 'translate3d(0, ' + y + 'px, 0)';
				ticking = false;
			});
		}, { passive: true });
	});

	// Spotlight cursor effect – same for category and product (home) cards; no product-only parallax
	document.querySelectorAll('.reveal-card, .collection-card, .product-card, .category-card, .testimonial-card').forEach(function (card) {
		if (prefersReducedMotion) return;
		card.addEventListener('mousemove', function (e) {
			const rect = card.getBoundingClientRect();
			const x = ((e.clientX - rect.left) / rect.width) * 100;
			const y = ((e.clientY - rect.top) / rect.height) * 100;
			card.style.setProperty('--mouse-x', x + '%');
			card.style.setProperty('--mouse-y', y + '%');
		});
	});

	// Magnetic hover + 3D tilt for cards - fluid, premium micro-interaction
	const tiltCards = document.querySelectorAll('.product-card, .category-card, .testimonial-card, .collection-card');
	const maxTilt = 8;
	const maxMove = 10;

	function initTiltCard(card) {
		if (prefersReducedMotion) return;

		const state = {
			currentX: 0, currentY: 0, currentRotateX: 0, currentRotateY: 0,
			targetX: 0, targetY: 0, targetRotateX: 0, targetRotateY: 0,
			rafId: null,
			inView: true
		};

		card.style.transformStyle = 'preserve-3d';
		card.style.perspective = '1500px'; // Increased perspective for deeper feel
		card.style.transition = 'transform 0.1s ease-out, box-shadow 0.3s ease';

		function lerp(start, end, factor) {
			return start + (end - start) * factor;
		}

		function updateTilt() {
			if (!state.inView) return;
			state.currentX = lerp(state.currentX, state.targetX, 0.15);
			state.currentY = lerp(state.currentY, state.targetY, 0.15);
			state.currentRotateX = lerp(state.currentRotateX, state.targetRotateX, 0.15);
			state.currentRotateY = lerp(state.currentRotateY, state.targetRotateY, 0.15);

			const zTranslate = Math.abs(state.currentRotateX) + Math.abs(state.currentRotateY) > 1 ? 15 : 0;
			card.style.transform = 'perspective(1500px) translate3d(' + state.currentX + 'px, ' + state.currentY + 'px, ' + zTranslate + 'px) rotateX(' + state.currentRotateX + 'deg) rotateY(' + state.currentRotateY + 'deg)';

			if (Math.abs(state.targetX - state.currentX) > 0.01 || Math.abs(state.targetY - state.currentY) > 0.01 || Math.abs(state.targetRotateX - state.currentRotateX) > 0.01) {
				state.rafId = requestAnimationFrame(updateTilt);
			} else {
				state.rafId = null;
			}
		}

		function stopTilt() {
			if (state.rafId !== null) {
				cancelAnimationFrame(state.rafId);
				state.rafId = null;
			}
			state.currentX = state.currentY = state.currentRotateX = state.currentRotateY = 0;
			state.targetX = state.targetY = state.targetRotateX = state.targetRotateY = 0;
			card.style.transform = '';
		}

		// Pause tilt when card is off-screen so scroll doesn't run 10+ RAF loops at once
		const tiltViewObserver = new IntersectionObserver(
			function (entries) {
				const entry = entries[0];
				state.inView = entry.isIntersecting;
				if (!entry.isIntersecting) {
					stopTilt();
				}
			},
			{ rootMargin: '50px 0px', threshold: 0 }
		);
		tiltViewObserver.observe(card);

		card.addEventListener('mousemove', function (e) {
			if (!state.inView) return;
			const rect = card.getBoundingClientRect();
			const centerX = rect.left + rect.width / 2;
			const centerY = rect.top + rect.height / 2;
			const x = (e.clientX - centerX) / (rect.width / 2);
			const y = (e.clientY - centerY) / (rect.height / 2);
			state.targetX = x * maxMove;
			state.targetY = y * maxMove - 6;
			state.targetRotateX = -y * maxTilt;
			state.targetRotateY = x * maxTilt;
			if (!state.rafId) state.rafId = requestAnimationFrame(updateTilt);
		});

		card.addEventListener('mouseleave', function () {
			state.targetX = state.targetY = state.targetRotateX = state.targetRotateY = 0;
			if (state.inView && !state.rafId) state.rafId = requestAnimationFrame(updateTilt);
		});
	}

	tiltCards.forEach(initTiltCard);

	// Scroll progress indicator + pulse at bottom (throttle more on home for smoother scroll, same look)
	const scrollProgress = document.getElementById('scroll-progress');
	if (scrollProgress) {
		let progressRaf = null;
		let cachedDocHeight = 0;
		let lastHeightUpdate = 0;
		var isHome = document.body.classList.contains('home');
		var progressHeightUpdateInterval = isHome ? 150 : 400;
		window.addEventListener('resize', function () {
			cachedDocHeight = 0;
		});
		window.addEventListener('scroll', function () {
			if (progressRaf !== null) {
				cancelAnimationFrame(progressRaf);
			}
			progressRaf = requestAnimationFrame(function () {
				const now = Date.now();
				if (now - lastHeightUpdate > progressHeightUpdateInterval) {
					cachedDocHeight = document.documentElement.scrollHeight - window.innerHeight;
					lastHeightUpdate = now;
				}
				const scrollTop = window.scrollY;
				const docHeight = cachedDocHeight > 0 ? cachedDocHeight : (document.documentElement.scrollHeight - window.innerHeight);
				const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
				scrollProgress.style.width = progress + '%';
				scrollProgress.classList.toggle('at-bottom', progress > 99 && !prefersReducedMotion);
				progressRaf = null;
			});
		}, { passive: true });
	}

	// Logo double-click easter egg
	const siteLogo = document.querySelector('.site-logo');
	const logoEaster = document.getElementById('logo-easter');
	if (siteLogo && logoEaster && !prefersReducedMotion) {
		let clickCount = 0;
		let clickTimer = null;
		siteLogo.addEventListener('click', function (e) {
			clickCount++;
			if (clickTimer) clearTimeout(clickTimer);
			clickTimer = setTimeout(function () {
				if (clickCount >= 2) {
					logoEaster.classList.add('visible');
					setTimeout(function () {
						logoEaster.classList.remove('visible');
					}, 2000);
				}
				clickCount = 0;
				clickTimer = null;
			}, 400);
		});
	}

	// Konami code
	const konamiCode = [38, 38, 40, 40, 37, 39, 37, 39, 66, 65];
	let konamiIndex = 0;
	if (!prefersReducedMotion) {
		document.addEventListener('keydown', function (e) {
			if (e.keyCode === konamiCode[konamiIndex]) {
				konamiIndex++;
				if (konamiIndex === konamiCode.length) {
					triggerKonami();
					konamiIndex = 0;
				}
			} else {
				konamiIndex = 0;
			}
		});
	}
	function triggerKonami() {
		const container = document.createElement('div');
		container.className = 'konami-celebration';
		document.body.appendChild(container);
		const colors = ['#b8860b', '#d4a84b', '#9a7209', '#c9a227'];
		for (let i = 0; i < 50; i++) {
			const p = document.createElement('div');
			p.className = 'konami-particle';
			p.style.left = Math.random() * 100 + 'vw';
			p.style.top = '0';
			p.style.background = colors[Math.floor(Math.random() * colors.length)];
			p.style.animationDelay = Math.random() * 0.5 + 's';
			container.appendChild(p);
		}
		setTimeout(function () {
			container.remove();
		}, 2500);
	}

	// Button ripple
	document.querySelectorAll('.btn-ripple').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			if (prefersReducedMotion) return;
			const rect = btn.getBoundingClientRect();
			const ripple = document.createElement('span');
			ripple.className = 'ripple';
			ripple.style.left = (e.clientX - rect.left) + 'px';
			ripple.style.top = (e.clientY - rect.top) + 'px';
			btn.appendChild(ripple);
			setTimeout(function () {
				ripple.remove();
			}, 600);
		});
	});

	// Nav link scramble on hover
	document.querySelectorAll('.primary-navigation a').forEach(function (link) {
		if (prefersReducedMotion) return;
		link.addEventListener('mouseenter', function () {
			const text = link.textContent;
			const chars = text.split('');
			link.innerHTML = chars.map(function (c) {
				return '<span class="nav-char">' + c + '</span>';
			}).join('');
			const spans = link.querySelectorAll('.nav-char');
			spans.forEach(function (s, i) {
				s.style.animation = 'letterPop 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards';
				s.style.animationDelay = (i * 0.03) + 's';
			});
			setTimeout(function () {
				link.textContent = text;
			}, 500);
		});
	});

	function initLetterReveal() {
		// Contact FAQ uses native <details>/<summary> - no JS accordion needed
		initScrollAnimations();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initLetterReveal);
	} else {
		initLetterReveal();
	}

	// Enhanced scroll reveals - direction-based, blur-to-focus, rotate-in, counter
	function initScrollAnimations() {
		document.querySelectorAll('.features__grid, .section-grid__title, .story-section__inner, .collections-hero__content, .shop-hero__content, .newsletter-strip__inner').forEach(function (el) {
			el.classList.add('animate-on-scroll', 'reveal-blur');
		});

		// Categories and home products: same scroll reveal (reveal-rotate every 3rd, else reveal-left/right)
		function addCategoryStyleReveal(selector) {
			document.querySelectorAll(selector).forEach(function (el, idx) {
				el.classList.add('animate-on-scroll');
				if (idx % 3 === 2) {
					el.classList.add('reveal-rotate');
				} else {
					el.classList.add(idx % 2 === 0 ? 'reveal-left' : 'reveal-right');
				}
			});
		}
		addCategoryStyleReveal('.category-grid .category-card');
		addCategoryStyleReveal('.product-grid .category-card');
		addCategoryStyleReveal('.shop-products .product-card, .category-products .product-card, ul.products .product-card');
		document.querySelectorAll('.testimonials-grid .testimonial-card').forEach(function (el, idx) {
			el.classList.add('animate-on-scroll', idx % 2 === 0 ? 'reveal-left' : 'reveal-right');
		});

		// Batch visible adds into one RAF per frame so scroll stays smooth (no design change)
		var pendingVisible = [];
		var visibleRafScheduled = false;
		const observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						pendingVisible.push(entry.target);
					}
				});
				if (pendingVisible.length && !visibleRafScheduled) {
					visibleRafScheduled = true;
					requestAnimationFrame(function () {
						pendingVisible.forEach(function (el) {
							el.classList.add('visible');
						});
						pendingVisible.length = 0;
						visibleRafScheduled = false;
					});
				}
			},
			{
				threshold: 0.1,
				rootMargin: '0px 0px -30px 0px',
			}
		);

		var observeSelectors = '.product-story, .animate-on-scroll, .features__grid, .section-grid__title, .story-section__inner, .dress-stories-home__title, .dress-stories-home__card, .category-card, .product-card, .testimonial-card, .collection-card, .collections-hero__content, .collections-grid-section, .shop-hero__content, .newsletter-strip__inner, .about-hero__content, .about-story__inner, .about-section__image, .about-section__content, .about-map-section__header, .about-map-section__title, .about-map-section__subtitle, .about-map-wrapper, .about-map, .about-map-legend, .about-team__heading, .about-team__member, .about-value-card, .about-values__title, .about-founder__inner, .about-cta__inner, .contact-form-section__title, .contact-form__wrapper, .contact-info__wrapper, .contact-follow__title, .contact-follow__icons, .contact-faq__title, .contact-faq__list, ul.products .product-card';
		var observeEls = document.querySelectorAll(observeSelectors);
		observeEls.forEach(function (el) {
			observer.observe(el);
		});
		function addVisibleToInViewport() {
			var vh = window.innerHeight;
			observeEls.forEach(function (el) {
				var rect = el.getBoundingClientRect();
				if (rect.top < vh && rect.bottom > 0 && !el.classList.contains('visible')) {
					el.classList.add('visible');
				}
			});
		}
		addVisibleToInViewport();
		requestAnimationFrame(addVisibleToInViewport);

		// Footer entrance - storytelling closure
		const siteFooter = document.querySelector('.site-footer');
		if (siteFooter) {
			const footerObserver = new IntersectionObserver(
				function (entries) {
					requestAnimationFrame(function () {
						if (entries[0].isIntersecting) {
							siteFooter.classList.add('footer-visible');
						}
					});
				},
				{ threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
			);
			footerObserver.observe(siteFooter);
		}

		// Counter animation for feature block (starts from current text if already 100)
		const counterBlock = document.querySelector('.feature-block[data-counter]');
		if (counterBlock) {
			const counterEl = counterBlock.querySelector('.feature-counter');
			const target = parseInt(counterBlock.getAttribute('data-counter'), 10) || 100;
			const counterObserver = new IntersectionObserver(
				function (entries) {
					if (!entries[0].isIntersecting || !counterEl) return;
					requestAnimationFrame(function () {
						if (!counterEl) return;
						const startVal = parseInt(counterEl.textContent, 10) || 0;
						let current = startVal;
						const duration = startVal < target ? 1500 : 0;
						const start = Date.now();
						function update() {
							const elapsed = Date.now() - start;
							current = Math.min(startVal + Math.floor((elapsed / duration) * (target - startVal)), target);
							counterEl.textContent = current;
							if (current < target && duration > 0) {
								requestAnimationFrame(update);
							} else {
								counterEl.textContent = target;
							}
						}
						requestAnimationFrame(update);
						counterObserver.unobserve(counterBlock);
					});
				},
				{ threshold: 0.3 }
			);
			counterObserver.observe(counterBlock);
		}

		// Feature icon rotate on scroll
		document.querySelectorAll('.feature-block__icon').forEach(function (icon) {
			const block = icon.closest('.feature-block');
			if (!block) return;
			const iconObserver = new IntersectionObserver(
				function (entries) {
					requestAnimationFrame(function () {
						if (entries[0].isIntersecting) {
							icon.classList.add('scroll-visible');
						}
					});
				},
				{ threshold: 0.3 }
			);
			iconObserver.observe(block);
			// Initial viewport check: show icons already in view (fix above-the-fold features section)
			function maybeRevealIcon() {
				var rect = block.getBoundingClientRect();
				var vh = window.innerHeight;
				if (rect.top < vh && rect.bottom > 0 && !icon.classList.contains('scroll-visible')) {
					icon.classList.add('scroll-visible');
				}
			}
			maybeRevealIcon();
			requestAnimationFrame(maybeRevealIcon);
		});
		window.addEventListener('load', function () {
			document.querySelectorAll('.feature-block__icon').forEach(function (icon) {
				var block = icon.closest('.feature-block');
				if (!block) return;
				var rect = block.getBoundingClientRect();
				var vh = window.innerHeight;
				if (rect.top < vh + 100 && rect.bottom > -100 && !icon.classList.contains('scroll-visible')) {
					icon.classList.add('scroll-visible');
				}
			});
		});

		// Line reveal - hero divider lines grow when in view
		document.querySelectorAll('[data-line-reveal]').forEach(function (el) {
			const lineObserver = new IntersectionObserver(
				function (entries) {
					requestAnimationFrame(function () {
						if (entries[0].isIntersecting) {
							entries[0].target.classList.add('revealed');
							lineObserver.unobserve(entries[0].target);
						}
					});
				},
				{ threshold: 0.3 }
			);
			lineObserver.observe(el);
		});

		// Text scramble on scroll - scramble then reveal when entering viewport
		const scrambleChars = '!@#$%^&*ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
		document.querySelectorAll('[data-scramble-on-scroll]').forEach(function (el) {
			const text = el.textContent;
			if (!text || prefersReducedMotion) return;
			const scrambleObserver = new IntersectionObserver(
				function (entries) {
					if (!entries[0].isIntersecting) return;
					const target = entries[0].target;
					scrambleObserver.unobserve(target);
					requestAnimationFrame(function () {
						let step = 0;
						const steps = 12;
						const id = setInterval(function () {
							let out = '';
							for (let i = 0; i < text.length; i++) {
								out += step < steps - 1 ? scrambleChars[Math.floor(Math.random() * scrambleChars.length)] : text[i];
							}
							target.textContent = out;
							step++;
							if (step >= steps) clearInterval(id);
						}, 40);
					});
				},
				{ threshold: 0.2 }
			);
			scrambleObserver.observe(el);
		});
	}


	// =========================================================================
	// PREMIUM CART ANIMATIONS & INTERACTIONS
	// =========================================================================

	// Animate number changes
	function animateNumber(element, newValue) {
		const oldValue = parseFloat(element.textContent.replace(/[^\d.]/g, '')) || 0;
		const duration = 400;
		const startTime = performance.now();

		function update(currentTime) {
			const elapsed = currentTime - startTime;
			const progress = Math.min(elapsed / duration, 1);
			const easeProgress = 1 - Math.pow(1 - progress, 3); // Ease out cubic
			const currentValue = oldValue + (newValue - oldValue) * easeProgress;

			// Format with currency symbol if present
			const formatted = element.textContent.includes('€')
				? currentValue.toFixed(2) + ' €'
				: currentValue.toFixed(2);
			element.textContent = formatted;

			if (progress < 1) {
				requestAnimationFrame(update);
			}
		}

		requestAnimationFrame(update);
	}

	// Quantity +/- : use delegation so buttons work on cart even if script runs before DOM or after AJAX.
	function setupQuantityDelegation() {
		document.addEventListener('click', function (e) {
			const btn = e.target.closest('.quantity__btn--minus, .quantity__btn--plus');
			if (!btn) return;
			const quantityDiv = btn.closest('.quantity');
			if (!quantityDiv) return;
			const input = quantityDiv.querySelector('input.qty');
			if (!input) return;
			e.preventDefault();
			e.stopPropagation();
			const val = parseFloat(input.value) || 0;
			const min = parseFloat(input.getAttribute('min')) || 0;
			const max = parseFloat(input.getAttribute('max'));
			const step = parseFloat(input.getAttribute('step')) || 1;
			if (btn.classList.contains('quantity__btn--minus')) {
				if (val <= min) return;
				input.value = Math.max(min, val - step);
			} else {
				if (max !== undefined && !isNaN(max) && val >= max) return;
				input.value = max !== undefined && !isNaN(max) ? Math.min(max, val + step) : val + step;
			}
			btn.style.transform = 'scale(0.9)';
			setTimeout(function () { btn.style.transform = ''; }, 150);
			input.dispatchEvent(new Event('change', { bubbles: true }));
		});
	}

	// No-op after delegation handles all +/- clicks (kept for updated_cart_totals compatibility)
	function initQuantityButtons() { }

	// Smooth cart update transitions
	function enhanceCartUpdates() {
		jQuery(document.body).on('updating_cart_totals', function () {
			// Add loading state
			const sidebar = document.querySelector('.cart-page__totals');
			if (sidebar) {
				sidebar.style.opacity = '0.6';
				sidebar.style.transition = 'opacity 0.3s ease';
			}
		});

		jQuery(document.body).on('updated_cart_totals', function () {
			// Restore sidebar opacity
			const sidebar = document.querySelector('.cart-page__totals');
			if (sidebar) {
				sidebar.style.opacity = '1';
			}

			// Re-init quantity buttons
			initQuantityButtons();
		});
	}

	// Smooth product removal
	function enhanceProductRemoval() {
		jQuery(document.body).on('click', 'a.remove', function (e) {
			const row = jQuery(this).closest('tr');
			row.css({
				'opacity': '1',
				'transform': 'translateX(0)'
			}).animate({
				opacity: 0,
				marginLeft: '-50px'
			}, 400, function () {
				row.css('pointer-events', 'none');
			});
		});
	}

	// Initialize all premium cart features (delegation makes +/- work on cart regardless of load order)
	setupQuantityDelegation();
	initQuantityButtons();
	enhanceCartUpdates();
	enhanceProductRemoval();

	// Auto-update cart on quantity change (no Update button; form submits automatically)
	jQuery(document.body).on('change', 'input.qty', function () {
		var $form = jQuery('.woocommerce-cart-form');
		if ($form.length) {
			$form.submit();
		}
	});

	// Intersection Observer for scroll-based animations (if needed)
	if ('IntersectionObserver' in window) {
		const observerOptions = {
			threshold: 0.1,
			rootMargin: '0px 0px -50px 0px'
		};

		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, observerOptions);

		document.querySelectorAll('.cart-page__cross-sells .product').forEach(el => {
			observer.observe(el);
		});
	}

	// Newsletter form: submit via AJAX so the page does not refresh; show message inline
	if (typeof jQuery !== 'undefined' && typeof isemoody_newsletter !== 'undefined') {
		jQuery(document).on('submit', '.newsletter-form', function (e) {
			e.preventDefault();
			var $form = jQuery(this);
			var $btn = $form.find('button[type="submit"]');
			var $messageWrap = jQuery('#newsletter-message');
			var email = $form.find('input[name="newsletter_email"]').val();
			if (!email || !email.trim()) return;
			$btn.prop('disabled', true);
			jQuery.post(isemoody_newsletter.ajax_url, {
				action: 'isemoody_newsletter_subscribe',
				isemoody_newsletter_nonce: $form.find('input[name="isemoody_newsletter_nonce"]').val(),
				newsletter_email: email.trim()
			}).done(function (res) {
				var type = res.success ? 'success' : 'error';
				var text = (res.data && res.data.message) ? res.data.message : (res.success ? 'Thank you!' : 'Something went wrong.');
				$messageWrap.html('<p class="newsletter-strip__message newsletter-strip__message--' + type + '">' + text + '</p>');
				if (res.success) {
					$form.find('input[name="newsletter_email"]').val('');
				}
			}).fail(function (xhr) {
				var text = (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) ? xhr.responseJSON.data.message : 'Something went wrong. Please try again.';
				$messageWrap.html('<p class="newsletter-strip__message newsletter-strip__message--error">' + text + '</p>');
			}).always(function () {
				$btn.prop('disabled', false);
			});
		});
	}

	// Testimonial form: submit via AJAX so the page does not refresh
	if (typeof jQuery !== 'undefined' && typeof isemoody_testimonial !== 'undefined') {
		jQuery(document).on('submit', '.testimonial-form', function (e) {
			e.preventDefault();
			var $form = jQuery(this);
			var $btn = $form.find('button[type="submit"]');
			var $messageWrap = jQuery('#testimonial-form-message');
			var name = $form.find('input[name="testimonial_name"]').val();
			var text = $form.find('textarea[name="testimonial_text"]').val();
			if (!name || !name.trim() || !text || !text.trim()) return;
			$messageWrap.removeClass('success error').html('');
			$btn.prop('disabled', true);
			jQuery.post(isemoody_testimonial.ajax_url, {
				action: 'isemoody_submit_testimonial',
				isemoody_testimonial_nonce: $form.find('input[name="isemoody_testimonial_nonce"]').val(),
				testimonial_name: name.trim(),
				testimonial_text: text.trim()
			}).done(function (res) {
				var type = res.success ? 'success' : 'error';
				var msg = (res.data && res.data.message) ? res.data.message : (res.success ? 'Thank you!' : 'Something went wrong.');
				$messageWrap.html('<p class="testimonial-form__message ' + type + '">' + msg + '</p>').addClass(type);
				if (res.success) {
					$form.find('input[name="testimonial_name"]').val('');
					$form.find('textarea[name="testimonial_text"]').val('');
				}
			}).fail(function (xhr) {
				var msg = (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) ? xhr.responseJSON.data.message : 'Something went wrong. Please try again.';
				$messageWrap.html('<p class="testimonial-form__message error">' + msg + '</p>').addClass('error');
			}).always(function () {
				$btn.prop('disabled', false);
			});
		});
	}

	// Shop archive: build URL from current page + filter state + optional orderby
	function shopBuildFilterUrl(orderbyValue) {
		var url = new URL(window.location.href);
		url.searchParams.delete('paged');
		if (orderbyValue != null) {
			url.searchParams.set('orderby', orderbyValue);
		}
		var sidebar = document.getElementById('shop-filters');
		if (sidebar) {
			var paramNames = ['filter_product_type', 'filter_print_type', 'filter_occasion', 'filter_color'];
			paramNames.forEach(function (param) {
				url.searchParams.delete(param);
				var checkboxes = sidebar.querySelectorAll('input[type="checkbox"][data-filter-param="' + param + '"]:checked');
				var swatches = param === 'filter_color' ? sidebar.querySelectorAll('.shop-filters__swatch[data-filter-param="' + param + '"].is-selected') : [];
				var slugs = [];
				checkboxes.forEach(function (cb) { slugs.push(cb.value); });
				swatches.forEach(function (sw) { slugs.push(sw.getAttribute('data-term-slug')); });
				if (slugs.length) {
					url.searchParams.set(param, slugs.join(','));
				}
			});
			var minInp = document.getElementById('shop-filter-price-min');
			var maxInp = document.getElementById('shop-filter-price-max');
			if (minInp && minInp.value !== '' && parseInt(minInp.value, 10) > 0) {
				url.searchParams.set('min_price', minInp.value);
			} else {
				url.searchParams.delete('min_price');
			}
			if (maxInp && maxInp.value !== '' && parseInt(maxInp.value, 10) > 0) {
				url.searchParams.set('max_price', maxInp.value);
			} else {
				url.searchParams.delete('max_price');
			}
		}
		return url.toString();
	}

	function doShopAjax(newUrl) {
		var wrap = document.getElementById('shop-archive-ajax-wrap');
		if (!wrap) return;
		wrap.classList.add('shop-archive-ajax-loading');
		fetch(newUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
			.then(function (r) { return r.text(); })
			.then(function (html) {
				var parser = new DOMParser();
				var doc = parser.parseFromString(html, 'text/html');
				var newWrap = doc.getElementById('shop-archive-ajax-wrap');
				var newFilters = doc.getElementById('shop-filters');
				var sidebarFilters = document.getElementById('shop-filters');
				if (newWrap) {
					wrap.innerHTML = newWrap.innerHTML;
				}
				if (newFilters && sidebarFilters) {
					var newInner = newFilters.querySelector('.shop-filters__inner');
					var curInner = sidebarFilters.querySelector('.shop-filters__inner');
					if (newInner && curInner) {
						curInner.innerHTML = newInner.innerHTML;
					}
					shopFiltersBindPriceDisplay();
				}
				window.history.pushState({ shopFilters: true }, '', newUrl);
			})
			.catch(function () {
				window.location.href = newUrl;
			})
			.finally(function () {
				wrap.classList.remove('shop-archive-ajax-loading');
			});
	}

	function doShopSortAjax(orderby) {
		var orderbySelect = document.querySelector('select.orderby');
		var orderbyVal = orderby != null ? orderby : (orderbySelect ? orderbySelect.value : null);
		var newUrl = shopBuildFilterUrl(orderbyVal);
		doShopAjax(newUrl);
	}

	function shopFiltersBindPriceDisplay() {
		var minInp = document.getElementById('shop-filter-price-min');
		var maxInp = document.getElementById('shop-filter-price-max');
		var minDisplay = document.getElementById('shop-filter-price-min-display');
		var maxDisplay = document.getElementById('shop-filter-price-max-display');
		if (!minInp || !maxInp) return;
		function updateDisplay() {
			var minV = minInp.value;
			var maxV = maxInp.value;
			if (parseInt(minV, 10) > parseInt(maxV, 10)) {
				maxInp.value = minV;
				maxV = minV;
			}
			if (minDisplay) minDisplay.textContent = minV;
			if (maxDisplay) maxDisplay.textContent = maxV;
		}
		minInp.addEventListener('input', updateDisplay);
		maxInp.addEventListener('input', updateDisplay);
		updateDisplay();
	}

	var sidebarFilters = document.getElementById('shop-filters');
	if (document.getElementById('shop-archive-ajax-wrap')) {
		shopFiltersBindPriceDisplay();

		document.addEventListener('change', function (e) {
			var select = e.target;
			if (!select || typeof select.matches !== 'function' || !select.matches('select.orderby')) return;
			if (!document.getElementById('shop-archive-ajax-wrap')) return;
			var form = select.closest && select.closest('form');
			if (!form || form.method && form.method.toLowerCase() !== 'get') return;
			e.preventDefault();
			e.stopPropagation();
			e.stopImmediatePropagation();
			doShopSortAjax(select.value);
		}, true);

		document.addEventListener('submit', function (e) {
			var form = e.target;
			if (!form || typeof form.matches !== 'function') return;
			var select = form.querySelector && form.querySelector('select[name="orderby"]');
			if (!select || !document.getElementById('shop-archive-ajax-wrap')) return;
			e.preventDefault();
			e.stopPropagation();
			e.stopImmediatePropagation();
			doShopSortAjax(select.value);
		}, true);

		window.addEventListener('popstate', function (e) {
			if (e.state && (e.state.shopOrderby || e.state.shopFilters) && document.getElementById('shop-archive-ajax-wrap')) {
				window.location.reload();
			}
		});
	}

	if (sidebarFilters) {
		var toggleBtn = document.getElementById('shop-filters-toggle');
		if (toggleBtn) {
			toggleBtn.addEventListener('click', function () {
				var expanded = this.getAttribute('aria-expanded') === 'true';
				this.setAttribute('aria-expanded', !expanded);
				sidebarFilters.classList.toggle('shop-filters--open', !expanded);
			});
		}
		sidebarFilters.addEventListener('click', function (e) {
			var swatch = e.target.closest('.shop-filters__swatch');
			if (swatch) {
				e.preventDefault();
				swatch.classList.toggle('is-selected');
			}
			var applyBtn = e.target.closest('.shop-filters__apply');
			if (applyBtn) {
				e.preventDefault();
				var newUrl = shopBuildFilterUrl();
				doShopAjax(newUrl);
				if (toggleBtn && toggleBtn.getAttribute('aria-expanded') === 'true') {
					toggleBtn.setAttribute('aria-expanded', 'false');
					sidebarFilters.classList.remove('shop-filters--open');
				}
			}
		});
	}
})();
