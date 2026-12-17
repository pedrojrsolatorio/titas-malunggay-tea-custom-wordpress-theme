/**
 * Tita's Malunggay Tea — main.js
 * Mobile nav, sticky header, form helpers.
 */
(function () {
	'use strict';

	document.documentElement.classList.remove('no-js');

	// ---------- Mobile navigation ----------
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.querySelector('.main-navigation');

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			nav.classList.toggle('is-open', !open);
			document.body.classList.toggle('nav-open', !open);
		});

		// Close on link click.
		nav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				toggle.setAttribute('aria-expanded', 'false');
				nav.classList.remove('is-open');
				document.body.classList.remove('nav-open');
			});
		});

		// Close on Escape.
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) {
				toggle.setAttribute('aria-expanded', 'false');
				nav.classList.remove('is-open');
				document.body.classList.remove('nav-open');
				toggle.focus();
			}
		});
	}

	// ---------- Sticky header shadow ----------
	var header = document.querySelector('.site-header');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}
})();
