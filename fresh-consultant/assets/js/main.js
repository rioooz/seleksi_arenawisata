(function () {
	'use strict';

	/* ---------------------------------------------------------------
	 * Mobile navigation
	 * ------------------------------------------------------------- */
	var header = document.getElementById('siteHeader');
	var navToggle = document.getElementById('navToggle');
	var mainNav = document.getElementById('mainNav');

	if (navToggle && header) {
		navToggle.addEventListener('click', function () {
			var open = header.classList.toggle('nav-open');
			navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			navToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
		});
	}

	window.addEventListener('resize', function () {
		if (window.innerWidth > 960 && header) {
			header.classList.remove('nav-open');
			if (navToggle) {
				navToggle.setAttribute('aria-expanded', 'false');
			}
		}
	});

	/* ---------------------------------------------------------------
	 * Search drawer
	 * ------------------------------------------------------------- */
	var searchToggle = document.getElementById('searchToggle');
	var searchDrawer = document.getElementById('searchDrawer');

	if (searchToggle && searchDrawer) {
		searchToggle.addEventListener('click', function () {
			var isHidden = searchDrawer.hasAttribute('hidden');
			if (isHidden) {
				searchDrawer.removeAttribute('hidden');
				var input = searchDrawer.querySelector('input');
				if (input) {
					input.focus();
				}
			} else {
				searchDrawer.setAttribute('hidden', '');
			}
			searchToggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
		});
	}

	/* ---------------------------------------------------------------
	 * Accordion
	 * ------------------------------------------------------------- */
	document.querySelectorAll('.accordion__head').forEach(function (head) {
		head.addEventListener('click', function () {
			var item = head.closest('.accordion__item');
			if (item) {
				item.classList.toggle('is-open');
			}
		});
	});

	/* ---------------------------------------------------------------
	 * Detail tabs
	 * ------------------------------------------------------------- */
	var tabs = document.querySelectorAll('.tab');
	var sections = document.querySelectorAll('.detail-section');

	tabs.forEach(function (tab) {
		tab.addEventListener('click', function () {
			tabs.forEach(function (t) {
				t.classList.remove('is-active');
			});
			tab.classList.add('is-active');

			var target = tab.getAttribute('data-tab');
			sections.forEach(function (section) {
				var show = target === 'overview' || section.getAttribute('data-section') === target;
				section.style.display = show ? '' : 'none';
			});
		});
	});

	/* ---------------------------------------------------------------
	 * Registration multi-step form
	 * ------------------------------------------------------------- */
	var form = document.getElementById('regForm');

	if (form) {
		var step = 1;
		var panels = Array.prototype.slice.call(form.querySelectorAll('.step-panel'));
		var bars = Array.prototype.slice.call(document.querySelectorAll('.steps__bars i'));
		var counter = document.getElementById('stepCounter');
		var stepLabel = document.getElementById('stepLabel');
		var next = document.getElementById('nextStep');
		var prev = document.getElementById('prevStep');
		var submit = document.getElementById('submitStep');
		var labels = { 1: 'Kebutuhan Pelatihan', 2: 'Data Peserta', 3: 'Konfirmasi' };

		function render() {
			panels.forEach(function (panel) {
				panel.classList.toggle('is-active', Number(panel.getAttribute('data-step')) === step);
			});
			bars.forEach(function (bar, index) {
				bar.classList.toggle('is-done', index < step);
			});

			if (counter) {
				counter.textContent = 'Langkah ' + step + ' dari 3';
			}
			if (stepLabel) {
				stepLabel.textContent = labels[step];
			}
			if (prev) {
				prev.hidden = step === 1;
			}
			if (next) {
				next.hidden = step === 3;
			}
			if (submit) {
				submit.hidden = step !== 3;
			}
		}

		function validate() {
			var panel = panels[step - 1];
			var fields = panel.querySelectorAll('input, textarea, select');
			for (var i = 0; i < fields.length; i++) {
				if (!fields[i].checkValidity()) {
					fields[i].reportValidity();
					return false;
				}
			}
			return true;
		}

		function fillReview() {
			form.querySelectorAll('[data-review]').forEach(function (node) {
				var field = form.querySelector('[name="' + node.getAttribute('data-review') + '"]');
				node.textContent = field && field.value.trim() ? field.value.trim() : '—';
			});
		}

		if (next) {
			next.addEventListener('click', function () {
				if (!validate()) {
					return;
				}
				if (step < 3) {
					step += 1;
					if (step === 3) {
						fillReview();
					}
					render();
					var card = document.querySelector('.reg-card');
					if (card && window.innerWidth < 960) {
						window.scrollTo({ top: card.offsetTop - 20, behavior: 'smooth' });
					}
				}
			});
		}

		if (prev) {
			prev.addEventListener('click', function () {
				if (step > 1) {
					step -= 1;
					render();
				}
			});
		}

		render();
	}

	/* ---------------------------------------------------------------
	 * Activity category filter
	 * ------------------------------------------------------------- */
	var filterButtons = document.querySelectorAll('.activity-filter');
	var activityCards = document.querySelectorAll('.activity-card[data-kategori]');
	var activityEmpty = document.getElementById('activityEmpty');

	if (filterButtons.length && activityCards.length) {
		filterButtons.forEach(function (button) {
			button.addEventListener('click', function () {
				filterButtons.forEach(function (btn) {
					btn.classList.remove('is-active');
				});
				button.classList.add('is-active');

				var filter = button.getAttribute('data-filter');
				var visible = 0;

				activityCards.forEach(function (card) {
					var show = filter === 'semua' || card.getAttribute('data-kategori') === filter;
					card.classList.toggle('is-hidden', !show);
					if (show) {
						visible++;
					}
				});

				if (activityEmpty) {
					activityEmpty.hidden = visible > 0;
				}
			});
		});
	}

	/* ---------------------------------------------------------------
	 * Copy article link
	 * ------------------------------------------------------------- */
	document.querySelectorAll('[data-copy-link]').forEach(function (button) {
		button.addEventListener('click', function () {
			var url = button.getAttribute('data-copy-link');
			var done = function () {
				button.classList.add('is-copied');
				button.setAttribute('aria-label', 'Tautan tersalin');
				window.setTimeout(function () {
					button.classList.remove('is-copied');
					button.setAttribute('aria-label', 'Salin tautan artikel');
				}, 1800);
			};

			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(url).then(done, done);
			} else {
				var temp = document.createElement('textarea');
				temp.value = url;
				document.body.appendChild(temp);
				temp.select();
				try {
					document.execCommand('copy');
				} catch (e) {
					/* clipboard unavailable */
				}
				document.body.removeChild(temp);
				done();
			}
		});
	});
})();
