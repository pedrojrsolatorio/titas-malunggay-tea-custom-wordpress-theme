/**
 * Tita's Malunggay Tea — animations.js
 * Scroll-triggered reveals + subtle GSAP enhancements.
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// ---------- IntersectionObserver reveals (always, no GSAP needed) ----------
	var revealEls = document.querySelectorAll('[data-reveal]');

	if (reduceMotion) {
		revealEls.forEach(function (el) { el.classList.add('is-visible'); });
	} else if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					var delay = entry.target.getAttribute('data-reveal-delay');
					if (delay) {
						entry.target.style.transitionDelay = (parseInt(delay, 10) * 0.09) + 's';
					}
					entry.target.classList.add('is-visible');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

		revealEls.forEach(function (el) { io.observe(el); });
	} else {
		revealEls.forEach(function (el) { el.classList.add('is-visible'); });
	}

	// ---------- GSAP enhancements (optional, graceful fallback) ----------
	if (reduceMotion || typeof window.gsap === 'undefined') return;

	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;

	if (ScrollTrigger) {
		gsap.registerPlugin(ScrollTrigger);
	}

	// Subtle parallax on about/discover images.
	if (ScrollTrigger) {
		document.querySelectorAll('.about-visual img, .discover-visual img').forEach(function (img) {
			gsap.fromTo(img,
				{ yPercent: -6 },
				{
					yPercent: 6,
					ease: 'none',
					scrollTrigger: {
						trigger: img,
						start: 'top bottom',
						end: 'bottom top',
						scrub: true
					}
				}
			);
		});

		// Section titles: gentle rise.
		document.querySelectorAll('.section-title').forEach(function (title) {
			gsap.from(title, {
				y: 24,
				opacity: 0.4,
				duration: 0.8,
				ease: 'power2.out',
				scrollTrigger: {
					trigger: title,
					start: 'top 88%',
					toggleActions: 'play none none none'
				}
			});
		});

		// Footer entrance.
		var footer = document.querySelector('.site-footer');
		if (footer) {
			gsap.from(footer.querySelectorAll('.footer-grid > div'), {
				y: 30,
				opacity: 0,
				duration: 0.7,
				stagger: 0.1,
				ease: 'power2.out',
				scrollTrigger: {
					trigger: footer,
					start: 'top 92%',
					toggleActions: 'play none none none'
				}
			});
		}
	}
})();
