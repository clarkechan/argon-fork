(function () {
	'use strict';

	function init() {
		var root = document.querySelector('.clarke-settings');
		if (!root) {
			return;
		}

		var colorInput = root.querySelector('input[name="argon_theme_color"]');
		var boxes = Array.prototype.slice.call(root.querySelectorAll('.themecolor-preview-box'));

		function currentColor() {
			return String((colorInput && colorInput.value) || '').toLowerCase();
		}

		function syncFromColor() {
			var current = currentColor();
			boxes.forEach(function (box) {
				var swatch = box.querySelector('.themecolor-preview');
				var color = swatch ? String(swatch.getAttribute('color') || '').toLowerCase() : '';
				var selected = color !== '' && color === current;
				box.classList.toggle('is-selected', selected);
				if (swatch) {
					swatch.setAttribute('aria-pressed', selected ? 'true' : 'false');
				}
			});
		}

		boxes.forEach(function (box) {
			var swatch = box.querySelector('.themecolor-preview');
			if (!swatch) {
				return;
			}
			var nameEl = box.querySelector('.themecolor-name');
			var label = nameEl ? nameEl.textContent.trim() : String(swatch.getAttribute('color') || '');
			swatch.setAttribute('role', 'button');
			swatch.setAttribute('tabindex', '0');
			swatch.setAttribute('aria-label', '主题色：' + label);
			swatch.addEventListener('keydown', function (event) {
				if (event.key === 'Enter' || event.key === ' ') {
					event.preventDefault();
					swatch.click();
				}
			});
		});

		if (colorInput) {
			colorInput.addEventListener('change', syncFromColor);
		}
		syncFromColor();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
