(function () {
	function start(roller) {
		var slides = roller.querySelectorAll('.sr-slide');
		if (slides.length < 2) {
			return;
		}
		var interval = parseInt(roller.getAttribute('data-interval'), 10) || 5000;
		var current = 0;
		slides[0].classList.add('sr-active');
		roller.classList.add('sr-initialized');

		var timer = setInterval(function () {
			slides[current].classList.remove('sr-active');
			current = (current + 1) % slides.length;
			slides[current].classList.add('sr-active');
		}, interval);

		roller.addEventListener('mouseenter', function () {
			clearInterval(timer);
		});
		roller.addEventListener('mouseleave', function () {
			timer = setInterval(function () {
				slides[current].classList.remove('sr-active');
				current = (current + 1) % slides.length;
				slides[current].classList.add('sr-active');
			}, interval);
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.sr-roller').forEach(start);
	});
})();
