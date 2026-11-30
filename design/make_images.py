"""Draws the images of the WordPress.org plugin page: the icon (animated, 256 and 128 px) and the banner
(1544x500 and the 772x250 reduction). The butterflies are the real ones of the plugin: the drawing code is taken
from assets/js/login.js, so the images match what visitors see.

Needs: playwright with Chromium, Pillow, the font Inter (system) and Lora (cd design && npm install).
Usage:  python3 design/make_images.py .wordpress-org [icon|banner]
"""
import base64, math, os, sys, tempfile
from playwright.sync_api import sync_playwright
from PIL import Image

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.dirname(HERE)
BG, GLOW = "#1E2B2F", "#2F454B"          # Velvet Leap dark
WHITE, MUTED = "#FFFFFF", "#AEB9BC"
SALMON, SALMON_DARK = "#F2A58C", "#D2603E"   # the Velvet Leap mark
CREAM, INK, LINE = "#F2EFE8", "#26231F", "#C9C3B5"   # the Meadow palette of the plugin
W, H = 1544, 500


def lora_css():
    css = ""
    for weight in (400, 700):
        path = os.path.join(HERE, "node_modules", "@fontsource", "lora", "files", f"lora-latin-{weight}-normal.woff2")
        data = base64.b64encode(open(path, "rb").read()).decode()
        css += f"@font-face{{font-family:'Lora';font-weight:{weight};src:url(data:font/woff2;base64,{data}) format('woff2')}}"
    return css


def load_art(page):
    """The four realistic butterflies (monarch, swallowtail, blue morpho, red admiral) as SVG markup."""
    src = open(os.path.join(ROOT, "assets", "js", "login.js"), encoding="utf-8").read()
    hook = "if (cfg.preview) {"
    assert src.count(hook) == 1, "login.js changed: update the hook in make_images.py"
    src = src.replace(hook, "window.__art = { realistic: ART.realistic };\n\t" + hook)
    page.set_content("<body></body>")
    page.add_script_tag(content="window.vlglConfig = {enabled:false, style:'realistic', count:1, vividness:3, preview:false};")
    page.add_script_tag(content=src)
    return page.evaluate("[0,1,2,3].map(i => window.__art.realistic[i]())")


def bfly(art, species, x, y, size, rot, wo=1.0, shadow=True):
    """One butterfly centred on x,y; rot in degrees (0 = head up); wo = how open the wings are (0..1)."""
    inner = art[species].replace('class="vlgl-wing"', f'transform="translate(50 0) scale({wo:.3f} 1) translate(-50 0)"')
    flt = ' filter="url(#bs)"' if shadow else ''
    return (f'<g{flt} transform="translate({x:.1f} {y:.1f}) rotate({rot:.1f}) scale({size / 100:.4f}) translate(-50 -50)">'
            f'{inner}</g>')


SHADOW = ('<filter id="bs" x="-30%" y="-30%" width="160%" height="170%">'
          '<feDropShadow dx="0" dy="5" stdDeviation="5" flood-color="#000" flood-opacity=".35"/></filter>')


# ------------------------------------------------------------------ icon

def icon_svg(art, wo, bob=0.0, S=512):
    return (f'<svg xmlns="http://www.w3.org/2000/svg" width="{S}" height="{S}" viewBox="0 0 {S} {S}"><defs>{SHADOW}'
            f'</defs><rect width="{S}" height="{S}" fill="{BG}"/>'
            f'{bfly(art, 0, 256, 268 + bob, 400, 0, wo)}</svg>')


def ease(t):
    return t * t * (3 - 2 * t)


def build_icons(out, page, art):
    jobs = []      # (name, wo, bob, ms)
    jobs.append(("hold0", 1.0, 0, 1300))
    for flap in range(2):
        n = 5
        for i in range(1, n + 1):
            jobs.append((f"c{flap}_{i}", 1.0 - 0.82 * ease(i / n), -8 * math.sin(math.pi * i / n), 55))
        for i in range(1, n + 1):
            jobs.append((f"o{flap}_{i}", 0.18 + 0.82 * ease(i / n), -8 * math.sin(math.pi * (1 - i / n)), 55))
        jobs.append((f"h{flap}", 1.0, 0, 260 if flap == 0 else 1500))
    with tempfile.TemporaryDirectory() as tmp:
        for name, wo, bob, ms in jobs:
            page.set_viewport_size({"width": 512, "height": 512})
            page.set_content(f'<body style="margin:0;background:{BG}">' + icon_svg(art, wo, bob) + "</body>")
            page.screenshot(path=f"{tmp}/{name}.png")
        for sz in (256, 128):
            frames = [Image.open(f"{tmp}/{n}.png").convert("RGB").resize((sz, sz), Image.LANCZOS) for n, *_ in jobs]
            dur = [j[3] for j in jobs]
            sample = frames[::max(1, len(frames) // 10)]
            mont = Image.new("RGB", (sz * len(sample), sz))
            for i, f in enumerate(sample):
                mont.paste(f, (i * sz, 0))
            pal = mont.quantize(colors=64, method=Image.Quantize.MEDIANCUT, dither=Image.Dither.NONE)
            q = [f.quantize(palette=pal, dither=Image.Dither.FLOYDSTEINBERG) for f in frames]
            q[0].save(f"{out}/icon-{sz}x{sz}.gif", save_all=True, append_images=q[1:], duration=dur, loop=0, optimize=True, disposal=1)


# ---------------------------------------------------------------- banner

def tiles():
    """Faint grid of rounded tiles (the Velvet Leap mark) that fades out towards the left."""
    out = ['<defs><linearGradient id="fade" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity="0"/>'
           f'<stop offset=".55" stop-color="#fff" stop-opacity="1"/></linearGradient><mask id="m"><rect x="700" y="0" width="{W - 700}" height="{H}" fill="url(#fade)"/></mask></defs>'
           '<g mask="url(#m)" opacity=".05">']
    size, gap = 56, 12
    for ix in range(0, 17):
        for iy in range(0, 9):
            out.append(f'<rect x="{700 + ix * (size + gap)}" y="{-14 + iy * (size + gap)}" width="{size}" height="{size}" rx="10" fill="#fff"/>')
    out.append('</g>')
    return "".join(out)


def mark(x, y):
    """3x3 tiles like the Velvet Leap avatar: the middle one in salmon, the last one dashed."""
    t, g, out = 13, 4, []
    for r in range(3):
        for c in range(3):
            px, py = x + c * (t + g), y + r * (t + g)
            if (r, c) == (1, 1):
                out.append(f'<rect x="{px}" y="{py}" width="{t}" height="{t}" rx="3" fill="{SALMON}"/>')
            elif (r, c) == (2, 2):
                out.append(f'<rect x="{px + .75}" y="{py + .75}" width="{t - 1.5}" height="{t - 1.5}" rx="3" fill="none" stroke="#BDC3C5" stroke-width="1.5" stroke-dasharray="3 3"/>')
            else:
                out.append(f'<rect x="{px}" y="{py}" width="{t}" height="{t}" rx="3" fill="{WHITE}"/>')
    return "".join(out)


def login_card(cx, cy):
    """A minimalist login form, like the page the plugin makes."""
    w, h = 320, 392
    x, y = cx - w / 2, cy - h / 2
    s = [f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="30" fill="{CREAM}" filter="url(#cardsh)"/>',
         f'<text x="{cx}" y="{y + 82}" text-anchor="middle" font-family="Lora" font-weight="700" font-size="36" fill="{INK}">Log in</text>']
    for i, label in enumerate((86, 70)):
        fy = y + 118 + i * 74
        s.append(f'<rect x="{x + 36}" y="{fy}" width="{label}" height="9" rx="4.5" fill="{LINE}"/>')
        s.append(f'<rect x="{x + 36}" y="{fy + 20}" width="{w - 72}" height="44" rx="11" fill="#FFFFFF" stroke="{LINE}" stroke-width="1.5"/>')
    s.append(f'<rect x="{x + 36}" y="{y + 278}" width="{w - 72}" height="46" rx="11" fill="{INK}"/>')
    s.append(f'<rect x="{cx - 52}" y="{y + 350}" width="104" height="9" rx="4.5" fill="{LINE}"/>')
    return "".join(s)


def banner_svg(art):
    cx, cy = 1196, 250
    flock = [  # species, x, y, size, rotation, openness
        (0, 1046, 70, 124, -34, 0.55),     # monarch resting on the corner of the form
        (2, 1448, 126, 156, 26, 0.88),     # blue morpho in flight
        (1, 930, 352, 136, -40, 0.72),     # swallowtail
        (3, 1318, 112, 96, 18, 0.92),      # red admiral over the form
        (0, 1478, 392, 78, 68, 0.82),      # small monarch
        (1, 905, 78, 66, 14, 0.62),        # small swallowtail
        (2, 1010, 452, 62, -22, 0.8),      # small morpho
    ]
    s = [f'<svg xmlns="http://www.w3.org/2000/svg" width="{W}" height="{H}" viewBox="0 0 {W} {H}"><defs>{SHADOW}'
         '<filter id="cardsh" x="-30%" y="-30%" width="160%" height="160%"><feDropShadow dx="0" dy="12" stdDeviation="16" flood-color="#000" flood-opacity=".38"/></filter>'
         f'<radialGradient id="glow" cx="{cx}" cy="{cy}" r="520" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="{GLOW}"/><stop offset="1" stop-color="{BG}" stop-opacity="0"/></radialGradient></defs>',
         f'<rect width="{W}" height="{H}" fill="{BG}"/><rect width="{W}" height="{H}" fill="url(#glow)"/>', tiles(),
         login_card(cx, cy)]
    for sp, x, y, size, rot, wo in flock:
        s.append(bfly(art, sp, x, y, size, rot, wo))
    s += [mark(120, 84),
          f'<text x="188" y="115" font-family="Inter" font-weight="600" font-size="21" letter-spacing="6" fill="#C9D0D2">VELVET LEAP</text>',
          f'<text x="116" y="232" font-family="Lora" font-weight="700" font-size="72" fill="{WHITE}">A login page</text>',
          f'<text x="116" y="316" font-family="Lora" font-weight="700" font-size="72" fill="{WHITE}">that <tspan fill="{SALMON}">flutters.</tspan></text>',
          f'<text x="120" y="378" font-family="Inter" font-weight="400" font-size="29" fill="{MUTED}">Animated butterflies that rest on the form</text>',
          f'<text x="120" y="418" font-family="Inter" font-weight="400" font-size="29" fill="{MUTED}">and flee from your mouse or finger.</text>',
          '</svg>']
    return "".join(s)


def build_banner(out, page, art):
    page.set_viewport_size({"width": W, "height": H})
    page.set_content(f'<style>{lora_css()}</style><body style="margin:0;background:{BG}">' + banner_svg(art) + "</body>")
    page.evaluate("document.fonts.ready")
    page.wait_for_timeout(400)
    path = f"{out}/banner-1544x500.png"
    page.screenshot(path=path)
    im = Image.open(path).convert("RGB")
    im.save(path, optimize=True)
    im.resize((772, 250), Image.LANCZOS).save(f"{out}/banner-772x250.png", optimize=True)


if __name__ == "__main__":
    out = sys.argv[1]
    what = sys.argv[2] if len(sys.argv) > 2 else "all"
    os.makedirs(out, exist_ok=True)
    with sync_playwright() as p:
        browser = p.chromium.launch()
        pg = browser.new_page()
        art = load_art(pg)
        if what in ("all", "banner"):
            build_banner(out, pg, art)
        if what in ("all", "icon"):
            build_icons(out, pg, art)
        browser.close()
    for f in sorted(os.listdir(out)):
        if f.startswith(("icon-", "banner-")):
            print(f, os.path.getsize(f"{out}/{f}") // 1024, "KB")
