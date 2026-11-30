/*
 * Velvet Leap Glade Login - butterflies.
 *
 * Vanilla JavaScript, no dependencies. Butterflies are inline SVG, moved with CSS
 * transforms. They flutter in bursts, rest on the edges of the login form and
 * flee from the mouse or a finger. Colors come from the CSS variables printed by
 * the plugin (--vlgl-butterfly, --vlgl-accent, --vlgl-text).
 */
(function () {
	'use strict';

	var cfg = window.vlglConfig;
	if (!cfg || typeof document.body === 'undefined') {
		return;
	}

	var STYLES = ['line', 'filled', 'realistic'];
	var reduce = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

	/* ------------------------------------------------------------------ art */

	var BODY_REAL = function (c) {
		return '<ellipse cx="50" cy="45.5" rx="3" ry="4.2" fill="' + c + '"/>' +
			'<ellipse cx="50" cy="58" rx="2" ry="11.5" fill="' + c + '"/>' +
			'<circle cx="50" cy="38.5" r="2.4" fill="' + c + '"/>' +
			'<path d="M49.2 37C47.5 31 44 27 40.5 26M50.8 37C52.5 31 56 27 59.5 26" fill="none" stroke="' + c + '" stroke-width="1" stroke-linecap="round"/>';
	};

	var FW = 'M50 47C56 26 76 10 91 14C98 18 97 31 90 41C83 49 66 53 50 52ZM50 47C44 26 24 10 9 14C2 18 3 31 10 41C17 49 34 53 50 52Z';
	var HW = 'M50 51C66 49 88 55 89 69C90 82 76 91 64 86C55 82 51 68 50 60ZM50 51C34 49 12 55 11 69C10 82 24 91 36 86C45 82 49 68 50 60Z';
	var HWT = 'M50 51C66 49 88 55 89 68C90 78 80 84 72 86C71 90 70 94 66 98C62 94 62 88 58 85C54 80 51 68 50 60ZM50 51C34 49 12 55 11 68C10 78 20 84 28 86C29 90 30 94 34 98C38 94 38 88 42 85C46 80 49 68 50 60Z';
	var BS = 'M48 47a12 9 0 1 0 24 0a12 9 0 1 0-24 0ZM28 47a12 9 0 1 0 24 0a12 9 0 1 0-24 0Z';
	var VEINS = 'M52 48C66 38 80 28 91 19M53 50C68 44 82 38 92 31M54 51C66 49 78 46 88 43M52 53C66 56 78 62 86 68M52 54C62 62 72 72 77 82M51 56C56 66 60 76 63 85M48 48C34 38 20 28 9 19M47 50C32 44 18 38 8 31M46 51C34 49 22 46 12 43M48 53C34 56 22 62 14 68M48 54C38 62 28 72 23 82M49 56C44 66 40 76 37 85';

	var ART = {
		line: function () {
			return '<svg viewBox="0 0 100 100" width="100%" height="100%" class="vlgl-ns" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="overflow:visible" focusable="false">' +
				'<g class="vlgl-wing">' +
				'<path d="M50 48C58 20 84 10 94 22C98 36 80 50 50 52Z"/>' +
				'<path d="M50 52C76 52 92 62 84 78C76 90 58 80 50 56Z"/>' +
				'<path d="M50 48C42 20 16 10 6 22C2 36 20 50 50 52Z"/>' +
				'<path d="M50 52C24 52 8 62 16 78C24 90 42 80 50 56Z"/>' +
				'</g>' +
				'<ellipse cx="50" cy="52" rx="2.4" ry="13" fill="currentColor" stroke="none"/>' +
				'<path d="M50 40C48 33 44 29 41 28M50 40C52 33 56 29 59 28"/>' +
				'</svg>';
		},
		filled: function () {
			return '<svg viewBox="0 0 100 100" width="100%" height="100%" style="overflow:visible" focusable="false">' +
				'<g class="vlgl-wing">' +
				'<path d="M50 48C58 20 84 10 94 22C98 36 80 50 50 52Z" fill="currentColor"/>' +
				'<path d="M50 52C76 52 92 62 84 78C76 90 58 80 50 56Z" fill="currentColor" fill-opacity=".7"/>' +
				'<path d="M50 48C42 20 16 10 6 22C2 36 20 50 50 52Z" fill="currentColor"/>' +
				'<path d="M50 52C24 52 8 62 16 78C24 90 42 80 50 56Z" fill="currentColor" fill-opacity=".7"/>' +
				'<circle cx="80" cy="27" r="3.2" fill="#FFFFFF" fill-opacity=".5"/>' +
				'<circle cx="20" cy="27" r="3.2" fill="#FFFFFF" fill-opacity=".5"/>' +
				'</g>' +
				'<ellipse cx="50" cy="52" rx="2.6" ry="13" style="fill:var(--vlgl-text)"/>' +
				'<path d="M50 40C48 33 44 29 41 28M50 40C52 33 56 29 59 28" fill="none" stroke-width="2.4" stroke-linecap="round" style="stroke:var(--vlgl-text)"/>' +
				'</svg>';
		},
		realistic: [
			/* monarch */
			function () {
				return '<g class="vlgl-wing" stroke-linejoin="round">' +
					'<path d="' + HW + '" fill="#EE8A28" stroke="#1D1511" stroke-width="3"/>' +
					'<path d="' + FW + '" fill="#F2922E" stroke="#1D1511" stroke-width="3"/>' +
					'<path d="' + BS + '" fill="#5A1E00" fill-opacity=".2"/>' +
					'<path d="' + VEINS + '" fill="none" stroke="#1D1511" stroke-width="1.1" stroke-opacity=".85" stroke-linecap="round"/>' +
					'<path d="M91.5 19.5h.01M92.5 26h.01M90.5 33h.01M86.5 40h.01M80 44.5h.01M71 47h.01M85.5 66h.01M83.8 76h.01M78.5 81.5h.01M72 83.5h.01M75 58.5h.01M8.5 19.5h.01M7.5 26h.01M9.5 33h.01M13.5 40h.01M20 44.5h.01M29 47h.01M14.5 66h.01M16.2 76h.01M21.5 81.5h.01M28 83.5h.01M25 58.5h.01" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>' +
					'</g>' + BODY_REAL('#2A211C');
			},
			/* swallowtail */
			function () {
				return '<g class="vlgl-wing" stroke-linejoin="round">' +
					'<path d="' + HWT + '" fill="#F5D63D" stroke="#17120F" stroke-width="4.6"/>' +
					'<path d="' + FW + '" fill="#F7DB48" stroke="#17120F" stroke-width="4.6"/>' +
					'<path d="' + BS + '" fill="#5A4A00" fill-opacity=".16"/>' +
					'<path d="M50 47C56 26 76 10 91 14C86 22 78 28 70 34C62 40 56 46 50 52ZM50 47C44 26 24 10 9 14C14 22 22 28 30 34C38 40 44 46 50 52Z" fill="#17120F"/>' +
					'<path d="' + VEINS + '" fill="none" stroke="#17120F" stroke-width="0.9" stroke-opacity=".8" stroke-linecap="round"/>' +
					'<path d="M92.8 19h.01M93.7 25.5h.01M92.1 33h.01M88.3 39.8h.01M82.4 44.3h.01M73 48h.01M7.2 19h.01M6.3 25.5h.01M7.9 33h.01M11.7 39.8h.01M17.6 44.3h.01M27 48h.01" fill="none" stroke="#F7DB48" stroke-width="2.4" stroke-linecap="round"/>' +
					'<path d="M84.3 62.5h.01M86.3 68.5h.01M85.9 74.5h.01M82 79.2h.01M15.7 62.5h.01M13.7 68.5h.01M14.1 74.5h.01M18 79.2h.01" fill="none" stroke="#5B8FE0" stroke-width="2.2" stroke-linecap="round"/>' +
					'<circle cx="72" cy="79" r="3" fill="#D8452B" stroke="#17120F" stroke-width="1"/>' +
					'<circle cx="28" cy="79" r="3" fill="#D8452B" stroke="#17120F" stroke-width="1"/>' +
					'</g>' + BODY_REAL('#2A211C');
			},
			/* blue morpho */
			function () {
				return '<g class="vlgl-wing" stroke-linejoin="round">' +
					'<path d="' + HW + '" fill="#2F72E4" stroke="#0A1A3C" stroke-width="2.6"/>' +
					'<path d="' + FW + '" fill="#2B6BE0" stroke="#0A1A3C" stroke-width="2.6"/>' +
					'<path d="' + BS + '" fill="#08205E" fill-opacity=".32"/>' +
					'<path d="M56 44C64 33 78 23 89 20C82 31 70 41 57 49ZM44 44C36 33 22 23 11 20C18 31 30 41 43 49ZM58 56C70 55 80 60 84 68C76 66 66 63 58 60ZM42 56C30 55 20 60 16 68C24 66 34 63 42 60Z" fill="#C4EEFF" fill-opacity=".34"/>' +
					'<path d="M84 15C93 15 98 22 96 32C94 38 91 41 90 41C91 32 89 22 84 15ZM16 15C7 15 2 22 4 32C6 38 9 41 10 41C9 32 11 22 16 15Z" fill="#0B1220"/>' +
					'<path d="M93 24h.01M94 30h.01M90 36h.01M7 24h.01M6 30h.01M10 36h.01" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round"/>' +
					'</g>' + BODY_REAL('#1A1410');
			},
			/* red admiral */
			function () {
				return '<g class="vlgl-wing" stroke-linejoin="round">' +
					'<path d="' + HW + '" fill="#2D2420" stroke="#120E0B" stroke-width="2.4"/>' +
					'<path d="' + FW + '" fill="#30261F" stroke="#120E0B" stroke-width="2.4"/>' +
					'<path d="' + BS + '" fill="#000000" fill-opacity=".2"/>' +
					'<path d="M64 41C70 33 80 27 89 26C91 32 89 38 83 43C77 47 69 49 61 49ZM36 41C30 33 20 27 11 26C9 32 11 38 17 43C23 47 31 49 39 49Z" fill="#D93A1E"/>' +
					'<path d="M83 63C86 72 80 81 70 83M17 63C14 72 20 81 30 83" fill="none" stroke="#D8431F" stroke-width="3.4" stroke-linecap="round"/>' +
					'<path d="M88.5 18h.01M91.5 22.5h.01M84.5 18h.01M11.5 18h.01M8.5 22.5h.01M15.5 18h.01" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"/>' +
					'</g>' + BODY_REAL('#14100D');
			}
		]
	};

	function artFor(style, b) {
		if (style === 'realistic') {
			return '<svg viewBox="0 0 100 100" width="100%" height="100%" style="overflow:visible" focusable="false">' +
				ART.realistic[b.sp % 4]() + '</svg>';
		}
		return ART[style]();
	}

	/* --------------------------------------------------------------- engine */

	var stage = null;
	var layerShadow = null;
	var layerFly = null;
	var sim = [];
	var raf = 0;
	var t = 0;
	var lastMove = -10;
	var ptr = null;
	var W = 0;
	var H = 0;

	function measure() {
		W = document.documentElement.clientWidth || window.innerWidth || 1024;
		H = window.innerHeight || 768;
	}

	function clamp(v, lo, hi) {
		v = Number(v);
		if (isNaN(v)) {
			v = lo;
		}
		return Math.max(lo, Math.min(hi, v));
	}

	function rnd(i, k) {
		var x = Math.sin(i * 127.1 + k * 311.7) * 43758.5453;
		return x - Math.floor(x);
	}

	function targetCount() {
		var n = Math.round(clamp(cfg.count, 1, 60));
		return W < 640 ? Math.min(n, 12) : n;
	}

	function ensureStage() {
		if (stage) {
			return;
		}
		stage = document.createElement('div');
		stage.className = 'vlgl-stage';
		stage.setAttribute('aria-hidden', 'true');
		layerShadow = document.createElement('div');
		layerShadow.className = 'vlgl-layer';
		layerFly = document.createElement('div');
		layerFly.className = 'vlgl-layer';
		stage.appendChild(layerShadow);
		stage.appendChild(layerFly);
		document.body.appendChild(stage);
	}

	function makeButterfly(i) {
		var r = function (k) {
			return rnd(i + 1, k);
		};
		var a = r(1) * Math.PI * 2;
		var realistic = cfg.style === 'realistic';
		return {
			i: i,
			x: r(3) * W,
			y: r(4) * H,
			a: a,
			vx: 0,
			vy: 0,
			base: 44 + r(2) * 34,
			size: realistic ? 34 + Math.pow(r(5), 1.3) * 40 : 28 + Math.pow(r(5), 1.4) * 42,
			sp: i % 4,
			c: Math.floor(r(7) * 3),
			fa: 0.35 + r(10) * 0.5,
			fb: 0.8 + r(11) * 0.7,
			fc: 2.2 + r(15) * 1.6,
			pa: r(12) * 6.283,
			pb: r(13) * 6.283,
			pc: r(16) * 6.283,
			ph: r(14) * 6.283,
			rot: ((a * 180 / Math.PI + 90) % 360 + 360) % 360,
			mode: 0, /* 0 flying, 1 landing, 2 resting */
			flapOn: true,
			flapUntil: 0.5 + r(8) * 1.2,
			fphase: r(9) * 6.283,
			wo: 0.9,
			alt: 1,
			fastUntil: 0,
			tx: 0,
			ty: 0,
			ox: 0,
			oy: 0,
			until: 0,
			el: null,
			wing: null,
			shadow: null
		};
	}

	function colorFor(b) {
		return b.c === 1 ? 'var(--vlgl-accent)' : 'var(--vlgl-butterfly)';
	}

	/* Build (or rebuild) the DOM of one butterfly for the current style. */
	function attach(b) {
		if (b.el && b.el.parentNode) {
			b.el.parentNode.removeChild(b.el);
		}
		if (b.shadow && b.shadow.parentNode) {
			b.shadow.parentNode.removeChild(b.shadow);
		}
		b.shadow = null;

		var el = document.createElement('div');
		el.className = 'vlgl-b';
		el.style.width = b.size.toFixed(0) + 'px';
		el.style.height = b.size.toFixed(0) + 'px';
		if (cfg.style !== 'realistic') {
			el.style.color = colorFor(b);
		}
		el.innerHTML = artFor(cfg.style, b);
		b.el = el;
		b.wing = el.querySelector('.vlgl-wing');
		layerFly.appendChild(el);

		if (cfg.style === 'realistic') {
			var sh = document.createElement('div');
			sh.className = 'vlgl-shadow';
			sh.style.width = b.size.toFixed(0) + 'px';
			sh.style.height = b.size.toFixed(0) + 'px';
			sh.style.transformOrigin = '0 0';
			b.shadow = sh;
			layerShadow.appendChild(sh);
		}
	}

	function detach(b) {
		if (b.el && b.el.parentNode) {
			b.el.parentNode.removeChild(b.el);
		}
		if (b.shadow && b.shadow.parentNode) {
			b.shadow.parentNode.removeChild(b.shadow);
		}
	}

	function syncCount() {
		var n = targetCount();
		while (sim.length < n) {
			var b = makeButterfly(sim.length);
			b.vx = Math.cos(b.a) * b.base * speedFactor();
			b.vy = Math.sin(b.a) * b.base * speedFactor();
			sim.push(b);
			attach(b);
		}
		while (sim.length > n) {
			detach(sim.pop());
		}
	}

	function clearAll() {
		stopLoop();
		for (var i = 0; i < sim.length; i++) {
			detach(sim[i]);
		}
		sim = [];
	}

	/* Liveliness 1 (calm) .. 5 (lively); 3 is the reference. */
	function vividness() {
		return clamp(cfg.vividness, 1, 5);
	}
	function speedFactor() {
		return 0.4 + 0.2 * vividness();
	}

	/* The login form: butterflies rest on its edges. */
	function loginRect() {
		var el = document.getElementById('login');
		var q = el ? el.getBoundingClientRect() : null;
		if (q && q.width > 0 && q.height > 0) {
			return q;
		}
		var hw = Math.min(170, W / 2 - 24);
		return { left: W / 2 - hw, right: W / 2 + hw, top: H / 2 - 260, bottom: H / 2 + 260, width: hw * 2, height: 520 };
	}

	function perchSpot(size, q) {
		var g = size / 2 + 8;
		var side = Math.floor(Math.random() * 4);
		var x;
		var y;
		if (side === 0) {
			x = q.left + Math.random() * q.width;
			y = q.top - g;
		} else if (side === 1) {
			x = q.left + Math.random() * q.width;
			y = q.bottom + g;
		} else if (side === 2) {
			x = q.left - g;
			y = q.top + Math.random() * q.height;
		} else {
			x = q.right + g;
			y = q.top + Math.random() * q.height;
		}
		if (x < size / 2 + 6 || x > W - size / 2 - 6 || y < size / 2 + 6 || y > H - size / 2 - 6) {
			return null;
		}
		return { x: x, y: y, ox: x - q.left, oy: y - q.top };
	}

	function startLanding(b, q) {
		for (var n = 0; n < 5; n++) {
			var s = perchSpot(b.size, q);
			if (!s) {
				continue;
			}
			var free = true;
			for (var i = 0; i < sim.length; i++) {
				var o = sim[i];
				if (o !== b && o.mode > 0 && Math.hypot(o.tx - s.x, o.ty - s.y) < 44) {
					free = false;
					break;
				}
			}
			if (free) {
				b.mode = 1;
				b.tx = s.x;
				b.ty = s.y;
				b.ox = s.ox;
				b.oy = s.oy;
				return true;
			}
		}
		return false;
	}

	function takeOff(b, p) {
		b.mode = 0;
		b.flapOn = true;
		b.flapUntil = t + 0.9 + Math.random() * 0.8;
		b.fphase = 0;
		b.a = p ? Math.atan2(b.y - p.y, b.x - p.x) : Math.random() * Math.PI * 2;
		b.vx = Math.cos(b.a) * b.base * speedFactor();
		b.vy = Math.sin(b.a) * b.base * speedFactor();
		if (p) {
			b.fastUntil = t + 0.9;
		}
	}

	/* A tap or click scatters everything nearby. */
	function burst(p) {
		var R = 230;
		for (var i = 0; i < sim.length; i++) {
			var b = sim[i];
			var dx = b.x - p.x;
			var dy = b.y - p.y;
			var d = Math.hypot(dx, dy) || 1;
			if (d < R) {
				if (b.mode > 0) {
					takeOff(b, p);
				}
				var k = 1 - d / R;
				b.vx += (dx / d) * 620 * k;
				b.vy += (dy / d) * 620 * k;
				b.fastUntil = t + 0.9;
			}
		}
	}

	function paint(b, now) {
		var sz = b.size;
		var by = b.mode !== 2 && b.flapOn ? Math.sin(b.fphase) * sz * 0.035 : 0;
		var rot = b.rot + (b.mode === 2 ? Math.sin(now * 1.1 + b.ph) * 3 : 0);
		b.el.style.transform = 'translate3d(' + (b.x - sz / 2).toFixed(1) + 'px,' + (b.y - sz / 2 + by).toFixed(1) + 'px,0) rotate(' + rot.toFixed(1) + 'deg)';
		if (b.wing) {
			b.wing.style.transform = 'scaleX(' + b.wo.toFixed(3) + ')';
		}
		if (b.shadow) {
			var sx = b.x + sz * (0.06 + 0.3 * b.alt);
			var sy = b.y + sz * (0.12 + 0.5 * b.alt);
			var sw = sz * (0.95 - 0.25 * b.alt);
			var sh = sz * 0.3;
			b.shadow.style.transform = 'translate3d(' + (sx - sw / 2).toFixed(1) + 'px,' + (sy - sh / 2).toFixed(1) + 'px,0) scale(' + (sw / sz).toFixed(3) + ',' + (sh / sz).toFixed(3) + ')';
			b.shadow.style.opacity = (0.4 - 0.22 * b.alt).toFixed(2);
		}
	}

	function tick(ts) {
		raf = requestAnimationFrame(tick);
		var now = ts / 1000;
		var dt = t ? Math.min(0.05, now - t) : 0.016;
		t = now;
		measure();
		syncCount();

		var v = vividness();
		var S = speedFactor();
		var F = 0.58 + 0.14 * v;
		var turn = 1.4 * (0.7 + 0.1 * v);
		var perchP = 0.14 - 0.02 * v;
		var m = 30;
		var q = loginRect();
		var calm = !ptr || t - lastMove > 2.5;
		var pr = ptr ? 80 + 20 * v + (ptr.touch ? 30 : 0) : 0;
		var maxResting = Math.ceil(sim.length * 0.3);
		var resting = 0;
		var i;
		for (i = 0; i < sim.length; i++) {
			if (sim[i].mode > 0) {
				resting++;
			}
		}

		for (i = 0; i < sim.length; i++) {
			var b = sim[i];
			var k = 0;
			var d = 1e9;
			var dx = 0;
			var dy = 0;
			if (ptr) {
				dx = b.x - ptr.x;
				dy = b.y - ptr.y;
				d = Math.hypot(dx, dy) || 1;
				if (d < pr) {
					k = 1 - d / pr;
				}
			}
			if (b.mode > 0) {
				b.tx = q.left + b.ox;
				b.ty = q.top + b.oy;
			}

			if (b.mode === 2) {
				var scared = ptr && d < pr * 0.8;
				if (scared || t > b.until) {
					takeOff(b, scared ? ptr : null);
					resting--;
				}
			} else if (b.mode === 1 && k > 0) {
				b.mode = 0;
				resting--;
			} else if (b.mode === 0 && calm && k === 0 && resting < maxResting && Math.random() < dt * perchP) {
				if (startLanding(b, q)) {
					resting++;
				}
			}

			if (b.mode === 2) {
				b.x = b.tx;
				b.y = b.ty;
			} else {
				if (t > b.flapUntil) {
					b.flapOn = !b.flapOn;
					b.flapUntil = t + (b.flapOn ? 0.7 + Math.random() * 0.9 : 0.25 + Math.random() * 0.5);
				}
				var flee = k > 0 || t < b.fastUntil;
				if (flee || b.mode === 1) {
					b.flapOn = true;
				}
				if (b.flapOn) {
					b.fphase += dt * (flee ? 11 : b.mode === 1 ? 9 : 7.5) * F * 6.283;
				}

				var tx;
				var ty;
				var base = b.base * S;
				if (b.mode === 1) {
					var ex = b.tx - b.x;
					var ey = b.ty - b.y;
					var ed = Math.hypot(ex, ey) || 1;
					var sp = Math.min(base * 1.1, 8 + ed * 1.8);
					tx = (ex / ed) * sp;
					ty = (ey / ed) * sp;
					b.a = Math.atan2(ey, ex);
					if (ed < 3) {
						b.mode = 2;
						b.until = t + 3 + Math.random() * 7;
						b.vx = 0;
						b.vy = 0;
						b.x = b.tx;
						b.y = b.ty;
					}
				} else {
					b.a += (Math.sin(t * b.fa + b.pa) + 0.8 * Math.sin(t * b.fb + b.pb) + 0.5 * Math.sin(t * b.fc + b.pc)) * turn * dt;
					if (b.x < m || b.x > W - m || b.y < m || b.y > H - m) {
						var da = Math.atan2(H / 2 - b.y, W / 2 - b.x) - b.a;
						da = Math.atan2(Math.sin(da), Math.cos(da));
						b.a += da * 2.5 * dt;
					}
					var sf = b.flapOn ? 0.8 + 0.45 * Math.sin(b.fphase + 1.2) : 0.45;
					tx = Math.cos(b.a) * base * sf;
					ty = Math.sin(b.a) * base * sf;
				}

				if (b.mode !== 2) {
					if (k > 0) {
						var spd = base + 460 * k;
						tx = tx * (1 - k) + (dx / d) * spd * k;
						ty = ty * (1 - k) + (dy / d) * spd * k;
						b.fastUntil = t + 0.7;
					}
					var ease = 1 - Math.exp(-dt * (8 + 10 * k));
					b.vx += (tx - b.vx) * ease;
					b.vy += (ty - b.vy) * ease;
					var sp2 = Math.hypot(b.vx, b.vy);
					if (sp2 > 640) {
						b.vx *= 640 / sp2;
						b.vy *= 640 / sp2;
					}
					b.x += b.vx * dt;
					b.y += b.vy * dt;
					if (b.x < 0) {
						b.x = 0;
						b.vx = Math.abs(b.vx) * 0.5;
					} else if (b.x > W) {
						b.x = W;
						b.vx = -Math.abs(b.vx) * 0.5;
					}
					if (b.y < 0) {
						b.y = 0;
						b.vy = Math.abs(b.vy) * 0.5;
					} else if (b.y > H) {
						b.y = H;
						b.vy = -Math.abs(b.vy) * 0.5;
					}
					if (b.mode === 0 && (k > 0 || sp2 > base * 1.5)) {
						b.a = Math.atan2(b.vy, b.vx);
					}
					var target = (b.a * 180 / Math.PI) + 90;
					var diff = (target - b.rot) % 360;
					if (diff > 180) {
						diff -= 360;
					}
					if (diff < -180) {
						diff += 360;
					}
					b.rot = (((b.rot + diff * (1 - Math.exp(-dt * 7))) % 360) + 360) % 360;
				}
			}

			var wt;
			if (b.mode === 2) {
				wt = 0.14 + 0.86 * Math.pow(0.5 + 0.5 * Math.sin(t * 0.8 + b.ph), 1.6);
			} else if (b.flapOn) {
				wt = 0.55 + 0.45 * Math.cos(b.fphase);
			} else {
				wt = 0.9;
			}
			b.wo += (wt - b.wo) * (1 - Math.exp(-dt * (b.mode === 2 ? 5 : 40)));
			var ta = b.mode === 0 ? 1 : b.mode === 1 ? 0.5 : 0;
			b.alt += (ta - b.alt) * (1 - Math.exp(-dt * 3));

			paint(b, t);
		}
	}

	function startLoop() {
		if (raf || reduce) {
			return;
		}
		t = 0;
		raf = requestAnimationFrame(tick);
	}

	function stopLoop() {
		if (raf) {
			cancelAnimationFrame(raf);
			raf = 0;
		}
	}

	/* Reduced motion: scatter the butterflies once and leave them still. */
	function paintStatic() {
		measure();
		syncCount();
		for (var i = 0; i < sim.length; i++) {
			var b = sim[i];
			b.x = Math.min(W, Math.max(0, rnd(i + 1, 3) * W));
			b.y = Math.min(H, Math.max(0, rnd(i + 1, 4) * H));
			b.wo = 0.9;
			b.mode = 0;
			b.flapOn = false;
			paint(b, 0);
		}
	}

	/* ------------------------------------------------------------- control */

	function show() {
		if (!cfg.enabled) {
			clearAll();
			return;
		}
		measure();
		ensureStage();
		syncCount();
		if (reduce) {
			paintStatic();
		} else {
			startLoop();
		}
	}

	/* Used by the settings preview (same-origin iframe) to apply changes live. */
	function update(next) {
		var styleChanged = false;
		if (typeof next.style === 'string' && STYLES.indexOf(next.style) !== -1 && next.style !== cfg.style) {
			cfg.style = next.style;
			styleChanged = true;
		}
		if (typeof next.count !== 'undefined') {
			cfg.count = clamp(next.count, 6, 40);
		}
		if (typeof next.vividness !== 'undefined') {
			cfg.vividness = clamp(next.vividness, 1, 5);
		}
		if (typeof next.enabled !== 'undefined') {
			cfg.enabled = !!next.enabled;
		}
		if (styleChanged && stage) {
			for (var i = 0; i < sim.length; i++) {
				var b = sim[i];
				b.size = cfg.style === 'realistic' ? 34 + Math.pow(rnd(b.i + 1, 5), 1.3) * 40 : 28 + Math.pow(rnd(b.i + 1, 5), 1.4) * 42;
				attach(b);
			}
		}
		show();
	}

	function onMove(e) {
		ptr = { x: e.clientX, y: e.clientY, touch: e.pointerType === 'touch' };
		lastMove = t;
	}

	function onDown(e) {
		onMove(e);
		burst(ptr);
	}

	function onUp(e) {
		if (e.pointerType === 'touch') {
			ptr = null;
		}
	}

	function onLeave() {
		ptr = null;
	}

	function onResize() {
		measure();
		if (reduce && cfg.enabled) {
			paintStatic();
		}
	}

	window.addEventListener('pointermove', onMove, { passive: true });
	window.addEventListener('pointerdown', onDown, { passive: true });
	window.addEventListener('pointerup', onUp, { passive: true });
	window.addEventListener('pointercancel', onLeave, { passive: true });
	document.documentElement.addEventListener('pointerleave', onLeave, { passive: true });
	window.addEventListener('resize', onResize, { passive: true });

	if (cfg.preview) {
		window.vlglEngine = { update: update };
	}

	show();
})();
