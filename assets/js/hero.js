/**
 * Tita's Malunggay Tea — hero.js
 * Hero slideshow + drifting leaf canvas.
 */
(function () {
	'use strict';

	var hero = document.getElementById('hero');
	if (!hero) return;

	var slides = Array.prototype.slice.call(hero.querySelectorAll('.hero-slide'));
	var dots = Array.prototype.slice.call(hero.querySelectorAll('.hero-dot'));
	var prevBtn = hero.querySelector('.hero-arrow--prev');
	var nextBtn = hero.querySelector('.hero-arrow--next');
	var current = 0;
	var timer = null;
	var INTERVAL = 6500;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function goTo(index) {
		if (!slides.length) return;
		current = (index + slides.length) % slides.length;

		slides.forEach(function (slide, i) {
			slide.classList.toggle('is-active', i === current);
		});
		dots.forEach(function (dot, i) {
			var active = i === current;
			dot.classList.toggle('is-active', active);
			dot.setAttribute('aria-selected', active ? 'true' : 'false');
		});
	}

	function next() { goTo(current + 1); }
	function prev() { goTo(current - 1); }

	function startAuto() {
		if (reduceMotion || slides.length < 2) return;
		stopAuto();
		timer = window.setInterval(next, INTERVAL);
	}

	function stopAuto() {
		if (timer) {
			window.clearInterval(timer);
			timer = null;
		}
	}

	if (nextBtn) nextBtn.addEventListener('click', function () { next(); startAuto(); });
	if (prevBtn) prevBtn.addEventListener('click', function () { prev(); startAuto(); });

	dots.forEach(function (dot, i) {
		dot.addEventListener('click', function () {
			goTo(i);
			startAuto();
		});
	});

	// Pause on hover / focus.
	hero.addEventListener('mouseenter', stopAuto);
	hero.addEventListener('mouseleave', startAuto);
	hero.addEventListener('focusin', stopAuto);
	hero.addEventListener('focusout', startAuto);

	// Keyboard when hero focused.
	hero.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowRight') { next(); startAuto(); }
		if (e.key === 'ArrowLeft') { prev(); startAuto(); }
	});

	goTo(0);
	startAuto();

	// ---------- Leaf drift canvas ----------
	var canvas = hero.querySelector('.hero-leaf-canvas');
	if (!canvas || reduceMotion) return;

	var ctx = canvas.getContext('2d');
	var leaves = [];
	var raf = null;
	var running = true;

	function resize() {
		var rect = hero.getBoundingClientRect();
		canvas.width = rect.width * window.devicePixelRatio;
		canvas.height = rect.height * window.devicePixelRatio;
		canvas.style.width = rect.width + 'px';
		canvas.style.height = rect.height + 'px';
		ctx.setTransform(window.devicePixelRatio, 0, 0, window.devicePixelRatio, 0, 0);
	}

	function makeLeaf(w, h) {
		return {
			x: Math.random() * w,
			y: Math.random() * h,
			size: 8 + Math.random() * 16,
			speedY: 0.15 + Math.random() * 0.35,
			speedX: -0.2 + Math.random() * 0.4,
			rot: Math.random() * Math.PI * 2,
			rotSpeed: (-0.01 + Math.random() * 0.02),
			opacity: 0.12 + Math.random() * 0.2,
			wobble: Math.random() * Math.PI * 2
		};
	}

	function initLeaves() {
		var w = hero.clientWidth;
		var h = hero.clientHeight;
		leaves = [];
		var count = Math.max(8, Math.min(18, Math.floor(w / 90)));
		for (var i = 0; i < count; i++) {
			leaves.push(makeLeaf(w, h));
		}
	}

	function drawLeaf(leaf) {
		ctx.save();
		ctx.translate(leaf.x, leaf.y);
		ctx.rotate(leaf.rot);
		ctx.globalAlpha = leaf.opacity;
		ctx.fillStyle = '#8FCB6A';
		ctx.beginPath();
		// Simple leaf shape: two quadratic curves.
		var s = leaf.size;
		ctx.moveTo(0, -s);
		ctx.quadraticCurveTo(s * 0.85, 0, 0, s);
		ctx.quadraticCurveTo(-s * 0.85, 0, 0, -s);
		ctx.fill();
		// Midrib.
		ctx.globalAlpha = leaf.opacity * 0.7;
		ctx.strokeStyle = '#1B4332';
		ctx.lineWidth = 1;
		ctx.beginPath();
		ctx.moveTo(0, -s * 0.85);
		ctx.lineTo(0, s * 0.85);
		ctx.stroke();
		ctx.restore();
	}

	function tick() {
		if (!running) return;
		var w = hero.clientWidth;
		var h = hero.clientHeight;
		ctx.clearRect(0, 0, w, h);

		for (var i = 0; i < leaves.length; i++) {
			var leaf = leaves[i];
			leaf.wobble += 0.015;
			leaf.x += leaf.speedX + Math.sin(leaf.wobble) * 0.3;
			leaf.y += leaf.speedY;
			leaf.rot += leaf.rotSpeed;

			if (leaf.y - leaf.size > h) {
				leaf.y = -leaf.size * 2;
				leaf.x = Math.random() * w;
			}
			if (leaf.x < -40) leaf.x = w + 20;
			if (leaf.x > w + 40) leaf.x = -20;

			drawLeaf(leaf);
		}

		raf = window.requestAnimationFrame(tick);
	}

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			running = entry.isIntersecting;
			if (running && !raf) {
				raf = window.requestAnimationFrame(tick);
			} else if (!running && raf) {
				window.cancelAnimationFrame(raf);
				raf = null;
			}
		});
	}, { threshold: 0.05 });

	resize();
	initLeaves();
	observer.observe(hero);
	raf = window.requestAnimationFrame(tick);

	window.addEventListener('resize', function () {
		resize();
		initLeaves();
	});
})();
