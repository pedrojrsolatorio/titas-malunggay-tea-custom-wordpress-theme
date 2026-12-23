/**
 * WooCommerce front-end enhancements.
 *
 * Keeps the header cart count accurate when WooCommerce updates the cart
 * through AJAX, the block Store API, or browser back/forward cache.
 */
(function () {
	'use strict';

	var data = window.titasData || {};
	var cartUrl = data.wcCartUrl || '';
	if (!cartUrl) {
		return;
	}

	function updateCount(count) {
		var counters = document.querySelectorAll('.titas-cart-count');
		if (!counters.length) {
			return;
		}
		counters.forEach(function (el) {
			el.textContent = String(count);
		});

		var cart = document.querySelector('a.titas-header-cart');
		if (cart) {
			var template = count === 1
				? (data.wcCartLabelOne || 'Shopping cart, %s item')
				: (data.wcCartLabelMany || 'Shopping cart, %s items');
			cart.setAttribute('aria-label', template.replace('%s', String(count)));
		}
	}

	function refresh() {
		if (!window.fetch) {
			return;
		}
		fetch(cartUrl, {
			credentials: 'same-origin',
			headers: { Accept: 'application/json' }
		})
			.then(function (response) {
				return response.ok ? response.json() : null;
			})
			.then(function (cart) {
				if (!cart) {
					return;
				}
				var count = 0;
				if (typeof cart.items_count === 'number') {
					count = cart.items_count;
				} else if (Array.isArray(cart.items)) {
					count = cart.items.reduce(function (total, item) {
						return total + (Number(item.quantity) || 0);
					}, 0);
				}
				updateCount(count);
			})
			.catch(function () {});
	}

	if (window.jQuery) {
		window.jQuery(document.body).on(
			'added_to_cart removed_from_cart updated_wc_div updated_cart_totals wc_fragments_refreshed wc_fragments_loaded',
			refresh
		);
	}

	document.body.addEventListener('wc-blocks_added_to_cart', refresh);
	document.body.addEventListener('wc-blocks_removed_from_cart', refresh);

	window.addEventListener('pageshow', function (event) {
		if (event.persisted) {
			refresh();
		}
	});
})();

/**
 * My Account: show login and register one at a time, centered.
 * The collapse class is added by JS only, so without JS both forms stay visible.
 */
(function () {
	'use strict';

	function initRegisterToggle() {
		var wrap = document.getElementById('customer_login');
		if (!wrap) {
			return;
		}
		var loginCol = wrap.querySelector('.col-1');
		var regCol = wrap.querySelector('.col-2');
		if (!loginCol || !regCol) {
			return;
		}

		wrap.classList.add('is-collapsed');

		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'titas-register-toggle';
		btn.setAttribute('aria-expanded', 'false');
		btn.textContent = 'Create an account';
		wrap.parentNode.insertBefore(btn, wrap.nextSibling);

		btn.addEventListener('click', function () {
			var collapsed = wrap.classList.toggle('is-collapsed');
			btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
			btn.textContent = collapsed ? 'Create an account' : 'Back to login';
			var focusTarget = null;
			if (!collapsed) {
				focusTarget = document.getElementById('reg_email');
			} else {
				focusTarget = document.getElementById('username');
			}
			(focusTarget || btn).focus();
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initRegisterToggle);
	} else {
		initRegisterToggle();
	}
})();
