/**
 * Lightweight Cyber Theme frontend utilities (Floating Back-to-Top & Reading Progress Bar).
 */
(function () {
	var btn = document.getElementById('cyber-back-to-top');
	var bar = document.getElementById('cyber-reading-progress');
	if (!btn && !bar) return;

	var ticking = false;

	var update = function () {
		ticking = false;
		var scrollY = window.scrollY || document.documentElement.scrollTop || 0;

		if (btn) {
			if (scrollY > 360) {
				btn.classList.add('is-visible');
			} else {
				btn.classList.remove('is-visible');
			}
		}

		if (bar) {
			var docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
			var pct = Math.min(100, Math.max(0, (scrollY / docHeight) * 100));
			bar.style.transform = 'scaleX(' + (pct / 100).toFixed(4) + ')';
		}
	};

	window.addEventListener(
		'scroll',
		function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		},
		{ passive: true }
	);
	update();

	if (btn) {
		btn.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}
})();
