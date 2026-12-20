# Shak Gears

Static website for Shak Gears Athletic Teamwear.

## Preview

```bash
python3 -m http.server 8000
```

Then open `http://localhost:8000`.

## Rebuild pages

```bash
python3 scripts/build_site.py
```

## Hosting

Upload the site files to the web root. `index.html` is the homepage. Clean URLs use folders such as `/products/soccer-uniforms/`.

Public phone and email are not on the site yet. Add them to the contact and quote pages when they are ready. The quote form currently prepares a request in the browser and does not email it.
