/*
 * Velvet Leap Glade Login - settings page.
 *
 * Media pickers, color pickers, contrast warnings and the live preview.
 * The color maths (derive) mirrors VLGL_Settings::derive() in PHP, so the
 * preview matches what visitors see.
 */
(function ($) {
	'use strict';

	var data = window.vlglAdmin || { palettes: {}, i18n: {} };
	var i18n = data.i18n || {};
	var form = document.getElementById('vlgl-form');
	var frame = document.getElementById('vlgl-preview-frame');
	if (!form) {
		return;
	}

	var HEX = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i;
	var KEYS = ['bg', 'text', 'button', 'link', 'butterfly', 'accent'];
	var media = { logo: '', bg: '' };

	/* ---------------------------------------------------------- color maths */

	function rgb(hex) {
		hex = hex.replace('#', '');
		if (hex.length === 3) {
			hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
		}
		return [parseInt(hex.substr(0, 2), 16), parseInt(hex.substr(2, 2), 16), parseInt(hex.substr(4, 2), 16)];
	}

	function mix(a, b, t) {
		var ra = rgb(a);
		var rb = rgb(b);
		var out = '#';
		for (var i = 0; i < 3; i++) {
			var v = Math.round(ra[i] * (1 - t) + rb[i] * t);
			v = Math.max(0, Math.min(255, v));
			out += ('0' + v.toString(16)).slice(-2).toUpperCase();
		}
		return out;
	}

	function luminance(hex) {
		var c = rgb(hex).map(function (v) {
			v = v / 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
		});
		return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
	}

	function contrast(a, b) {
		var la = luminance(a);
		var lb = luminance(b);
		return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05);
	}

	function derive(c) {
		var dark = luminance(c.bg) < 0.18;
		return {
			'bg': c.bg,
			'bg2': mix(c.bg, c.accent, 0.14),
			'text': c.text,
			'label': mix(c.text, c.bg, 0.2),
			'muted': mix(c.text, c.bg, 0.35),
			'link': c.link,
			'link-hover': mix(c.link, c.text, 0.35),
			'button': c.button,
			'button-text': contrast(c.button, '#FFFFFF') >= contrast(c.button, '#111111') ? '#FFFFFF' : '#111111',
			'field-bg': dark ? mix(c.bg, '#FFFFFF', 0.08) : '#FFFFFF',
			'field-border': mix(c.text, c.bg, 0.5),
			'butterfly': c.butterfly,
			'accent': c.accent,
			'dark': dark ? 1 : 0
		};
	}

	/* Exposed for the test that compares it with the PHP version. */
	window.vlglDerive = derive;

	/* ---------------------------------------------------------------- reading */

	function field(name) {
		return form.querySelector('[name="vlgl_settings[' + name + ']"]');
	}

	function checked(name) {
		var el = form.querySelector('[name="vlgl_settings[' + name + ']"]:checked');
		return el ? el.value : '';
	}

	function currentColors() {
		var palette = checked('palette');
		var base = data.palettes[palette];
		if (base) {
			return $.extend({}, base);
		}
		var fallback = data.palettes.meadow || {};
		var out = {};
		KEYS.forEach(function (key) {
			var input = form.querySelector('.vlgl-color[data-key="' + key + '"]');
			var value = input ? input.value.trim() : '';
			out[key] = HEX.test(value) ? value : fallback[key];
		});
		return out;
	}

	/* -------------------------------------------------------- contrast notice */

	function updateContrast(colors) {
		var box = document.getElementById('vlgl-contrast');
		if (!box) {
			return;
		}
		var messages = [];
		if (contrast(colors.text, colors.bg) < 4.5) {
			messages.push(i18n.lowTextBg);
		}
		if (contrast(colors.button, colors.bg) < 3) {
			messages.push(i18n.lowButton);
		}
		if (contrast(colors.link, colors.bg) < 4.5) {
			messages.push(i18n.lowLink);
		}
		box.textContent = messages.join(' ');
		box.hidden = messages.length === 0;
	}

	/* ------------------------------------------------------------- the preview */

	function backgroundValue(mode, d) {
		if (mode === 'gradient') {
			return 'linear-gradient(160deg,var(--vlgl-bg),var(--vlgl-bg2)) fixed';
		}
		if (mode === 'image' && media.bg) {
			var c = rgb(d.bg);
			var alpha = (Number(field('bg_overlay').value) / 100).toFixed(2);
			var veil = 'rgba(' + c[0] + ',' + c[1] + ',' + c[2] + ',' + alpha + ')';
			return 'linear-gradient(' + veil + ',' + veil + '),url("' + media.bg.replace(/"/g, '%22') + '") center / cover fixed var(--vlgl-bg)';
		}
		return 'var(--vlgl-bg)';
	}

	function applyPreview() {
		var colors = currentColors();
		var d = derive(colors);
		updateContrast(colors);

		/* palette swatches of the custom card follow the color fields */
		$('.vlgl-custom-swatches i').each(function () {
			var input = form.querySelector('.vlgl-color[data-key="' + this.getAttribute('data-key') + '"]');
			if (input && HEX.test(input.value.trim())) {
				this.style.background = input.value.trim();
			}
		});

		var doc;
		var win;
		try {
			doc = frame && frame.contentDocument;
			win = frame && frame.contentWindow;
		} catch (e) {
			return;
		}
		if (!doc || !doc.body || !doc.querySelector('#login')) {
			return;
		}
		var body = doc.body;

		Object.keys(d).forEach(function (key) {
			if (key !== 'dark') {
				body.style.setProperty('--vlgl-' + key, d[key]);
			}
		});
		body.style.setProperty('background', backgroundValue(checked('bg_mode'), d));

		var style = checked('style') || 'realistic';
		['line', 'filled', 'realistic'].forEach(function (s) {
			body.classList.toggle('vlgl-style-' + s, s === style);
		});
		body.classList.toggle('vlgl-dark', !!d.dark);

		var logo = media.logo || data.themeLogo || '';
		body.classList.toggle('vlgl-has-logo', !!logo);
		var logoLink = doc.querySelector('.wp-login-logo a');
		if (logoLink) {
			logoLink.style.backgroundImage = logo ? 'url("' + logo.replace(/"/g, '%22') + '")' : '';
		}

		var title = doc.querySelector('.vlgl-title');
		if (title) {
			title.textContent = field('title').value.trim() || i18n.defaultTitle;
		}
		setLine(doc.querySelector('.vlgl-welcome'), field('welcome').value.trim());
		setLine(doc.querySelector('.vlgl-footer'), field('footer').value.trim());

		if (win && win.vlglEngine) {
			win.vlglEngine.update({
				enabled: field('butterflies').checked,
				style: style,
				count: field('count').value,
				vividness: field('vividness').value
			});
		}
	}

	function setLine(el, text) {
		if (!el) {
			return;
		}
		el.textContent = text;
		el.hidden = text === '';
	}

	/* ---------------------------------------------------------------- controls */

	function togglePanels() {
		var custom = document.getElementById('vlgl-custom');
		if (custom) {
			custom.hidden = checked('palette') !== 'custom';
		}
		var bg = document.getElementById('vlgl-bg-image');
		if (bg) {
			bg.hidden = checked('bg_mode') !== 'image';
		}
		var out = document.getElementById('vlgl-overlay-out');
		if (out) {
			out.textContent = field('bg_overlay').value + '%';
		}
	}

	function picker(prefix, mediaKey, title) {
		var idInput = document.getElementById('vlgl-' + prefix + '-id');
		var thumb = document.getElementById('vlgl-' + prefix + '-thumb');
		var pick = document.getElementById('vlgl-' + prefix + '-pick');
		var remove = document.getElementById('vlgl-' + prefix + '-remove');
		var mediaFrame = null;

		var img = thumb ? thumb.querySelector('img') : null;
		media[mediaKey] = img ? img.getAttribute('src') : '';

		if (!pick || !window.wp || !wp.media) {
			return;
		}

		$(pick).on('click', function (event) {
			event.preventDefault();
			if (!mediaFrame) {
				mediaFrame = wp.media({
					title: title,
					button: { text: i18n.useImage },
					library: { type: 'image' },
					multiple: false
				});
				mediaFrame.on('select', function () {
					var attachment = mediaFrame.state().get('selection').first().toJSON();
					var thumbUrl = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
					idInput.value = attachment.id;
					$(thumb).empty().append($('<img>').attr({ src: thumbUrl, alt: '' }));
					media[mediaKey] = attachment.url;
					remove.hidden = false;
					applyPreview();
				});
			}
			mediaFrame.open();
		});

		$(remove).on('click', function (event) {
			event.preventDefault();
			idInput.value = '0';
			$(thumb).empty();
			media[mediaKey] = '';
			remove.hidden = true;
			applyPreview();
		});
	}

	function init() {
		picker('logo', 'logo', i18n.chooseLogo);
		picker('bg', 'bg', i18n.chooseBg);

		$('.vlgl-color').wpColorPicker({
			change: function (event, ui) {
				$(event.target).val(ui.color.toString());
				applyPreview();
			},
			clear: function () {
				applyPreview();
			}
		});

		$(form).on('input change', function () {
			togglePanels();
			applyPreview();
		});

		if (frame) {
			frame.addEventListener('load', applyPreview);
		}

		togglePanels();
		applyPreview();
	}

	$(init);
})(jQuery);
