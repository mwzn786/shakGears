#!/usr/bin/env python3
"""Generate the static Shak Gears marketing site."""

from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
SITE = "https://shakgears.com"

PRODUCTS = [
    {
        "slug": "soccer-uniforms",
        "mark": "SC",
        "name": "Soccer uniforms",
        "short": "Custom soccer jerseys and kits for clubs, schools, and leagues.",
        "audience": "club directors, coaches, school programs, and league organizers",
        "details": "Soccer kits can include the jersey, shorts, and matching warm-up pieces. Designs can carry club colors, crest, sponsor marks, player names, and numbers.",
    },
    {
        "slug": "basketball-uniforms",
        "mark": "BK",
        "name": "Basketball uniforms",
        "short": "Custom basketball uniforms for youth leagues, AAU teams, schools, and colleges.",
        "audience": "AAU programs, youth leagues, high schools, colleges, and basketball academies",
        "details": "Basketball packages can cover game jerseys and shorts, with matching warm-ups for travel and sideline use. Reversible and single-side looks can be quoted from the team brief.",
    },
    {
        "slug": "cricket-uniforms",
        "mark": "CK",
        "name": "Cricket uniforms",
        "short": "Custom cricket uniforms for clubs, schools, and match-day teams.",
        "audience": "cricket clubs, school teams, and league organizers in the United States and Canada",
        "details": "Cricket uniforms can be quoted as a coordinated kit with team colors, crest, names, and numbers. Share the match format and roster so the kit matches how the team plays.",
    },
    {
        "slug": "baseball-uniforms",
        "mark": "BB",
        "name": "Baseball uniforms",
        "short": "Custom baseball uniforms for travel teams, Little League, and high school programs.",
        "audience": "travel baseball teams, Little League organizations, high school programs, and academies",
        "details": "Baseball orders can include jerseys and pants, with names, numbers, and team marks. Caps and related team pieces can be discussed in the same quote.",
    },
    {
        "slug": "tracksuits",
        "mark": "TS",
        "name": "Tracksuits",
        "short": "Custom tracksuits for warm-ups, travel, and team presentation.",
        "audience": "teams, schools, clubs, and dealers outfitting a full travel look",
        "details": "Tracksuits give a team one look from arrival through warm-up. Colors, logos, and player or staff names can be included in the design brief.",
    },
    {
        "slug": "running-shorts",
        "mark": "RS",
        "name": "Running shorts",
        "short": "Custom running shorts for training groups, teams, and events.",
        "audience": "running clubs, school programs, teams, and event organizers",
        "details": "Running shorts can be matched to the rest of a team kit, with colors and marks kept consistent across training and competition apparel.",
    },
    {
        "slug": "hoodies",
        "mark": "HD",
        "name": "Hoodies",
        "short": "Custom team hoodies for athletes, coaches, and supporters.",
        "audience": "clubs, schools, academies, and dealers building team merchandise",
        "details": "Hoodies work as sideline layers and team apparel. They can carry the same crest, colors, and names used on the game uniform.",
    },
    {
        "slug": "polo-shirts",
        "mark": "PL",
        "name": "Polo shirts",
        "short": "Custom polo shirts for coaches, staff, and team presentation.",
        "audience": "coaches, athletic departments, clubs, and corporate sports events",
        "details": "Polo shirts are suited to coaches, staff, and travel days when a team wants a clean, consistent look away from the game uniform.",
    },
]

PAGES = []


def prefix_for(path: str) -> str:
    depth = path.strip("/").count("/")
    if path.endswith(".html") and "/" not in path.strip("/"):
        return ""
    if path in ("", "/"):
        return ""
    return "../" * (depth + (0 if path.endswith("/") or path == "" else 0))


def rel_prefix(url_path: str) -> str:
    parts = [p for p in url_path.strip("/").split("/") if p]
    if url_path.endswith(".html"):
        parts = parts[:-1]
    return "../" * len(parts)


def nav(current: str, prefix: str) -> str:
    product_links = "\n".join(
        f'<a href="{prefix}products/{item["slug"]}/">{item["name"]}</a>' for item in PRODUCTS
    )
    links = [
        ("/products/", "Products"),
        ("/about/", "About"),
        ("/how-to-order/", "How to order"),
        ("/faq/", "FAQ"),
        ("/contact/", "Contact"),
    ]
    items = [
        f'''<details class="nav-drop">
          <summary>Products</summary>
          <div class="drop-panel">
            <a href="{prefix}products/">All products</a>
            {product_links}
          </div>
        </details>'''
    ]
    for href, label in links[1:]:
        current_attr = ' aria-current="page"' if current == href else ""
        items.append(f'<a href="{prefix}{href.lstrip("/")}"{current_attr}>{label}</a>')
    items.append(f'<a class="button" href="{prefix}quote/">Get a quote</a>')
    return "\n".join(items)


def layout(page: dict) -> str:
    prefix = rel_prefix(page["path"])
    canonical = SITE + page["path"]
    crumbs = page.get("crumbs", [("Home", "/")])
    crumb_html = "".join(
        f'<li><a href="{prefix}{href.lstrip("/")}">{label}</a></li>' if href else f"<li>{label}</li>"
        for label, href in crumbs
    )
    schema = page.get("schema", "")
    return f"""<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{page["title"]}</title>
    <meta name="description" content="{page["description"]}" />
    <link rel="canonical" href="{canonical}" />
    <meta name="robots" content="index, follow" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Shak Gears" />
    <meta property="og:title" content="{page["title"]}" />
    <meta property="og:description" content="{page["description"]}" />
    <meta property="og:url" content="{canonical}" />
    <meta property="og:image" content="{SITE}/assets/logo.png" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title" content="{page["title"]}" />
    <meta name="twitter:description" content="{page["description"]}" />
    <link rel="icon" href="{prefix}assets/logo.png" type="image/png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{prefix}css/styles.css" />
    {schema}
  </head>
  <body>
    <a class="skip-link" href="#content">Skip to content</a>
    <div class="topbar">
      <div class="wrap">
        <span class="topbar-note">Custom athletic teamwear for the United States and Canada</span>
        <a href="{prefix}quote/">Request team pricing</a>
      </div>
    </div>
    <header class="site-header">
      <div class="wrap header-row">
        <a class="logo" href="{prefix or "./"}">
          <img src="{prefix}assets/logo.png" alt="Shak Gears Athletic Teamwear" width="148" height="98" />
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">Menu</button>
        <nav class="site-nav" id="site-nav" aria-label="Primary">
          {nav(page["path"], prefix)}
        </nav>
      </div>
    </header>
    <main id="content">
      {page["body"]}
    </main>
    <footer class="site-footer">
      <div class="wrap footer-grid">
        <div>
          <span class="footer-logo"><img src="{prefix}assets/logo.png" alt="Shak Gears" width="148" height="98" /></span>
          <p>Shak Gears makes custom athletic teamwear for teams, schools, clubs, and uniform dealers in the United States and Canada.</p>
        </div>
        <div>
          <h2>Products</h2>
          <ul>
            {''.join(f'<li><a href="{prefix}products/{item["slug"]}/">{item["name"]}</a></li>' for item in PRODUCTS)}
          </ul>
        </div>
        <div>
          <h2>Company</h2>
          <ul>
            <li><a href="{prefix}about/">About</a></li>
            <li><a href="{prefix}custom-uniforms/">Custom uniforms</a></li>
            <li><a href="{prefix}sublimated-uniforms/">Sublimated uniforms</a></li>
            <li><a href="{prefix}team-packages/">Team packages</a></li>
            <li><a href="{prefix}dealers/">Dealers</a></li>
            <li><a href="{prefix}schools-clubs/">Schools and clubs</a></li>
          </ul>
        </div>
        <div>
          <h2>Help</h2>
          <ul>
            <li><a href="{prefix}how-to-order/">How to order</a></li>
            <li><a href="{prefix}size-charts/">Size charts</a></li>
            <li><a href="{prefix}catalogs/">Catalogs</a></li>
            <li><a href="{prefix}gallery/">Gallery</a></li>
            <li><a href="{prefix}resources/">Resources</a></li>
            <li><a href="{prefix}faq/">FAQ</a></li>
            <li><a href="{prefix}sitemap/">Sitemap</a></li>
            <li><a href="{prefix}quote/">Get a quote</a></li>
          </ul>
        </div>
      </div>
      <div class="wrap legal">© 2026 Shak Gears Athletic Teamwear. United States and Canada.</div>
    </footer>
    <script src="{prefix}js/main.js"></script>
  </body>
</html>
"""


def org_schema() -> str:
    return """<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Shak Gears",
      "alternateName": "Shak Gears Athletic Teamwear",
      "url": "https://shakgears.com/",
      "logo": "https://shakgears.com/assets/logo.png",
      "description": "Custom athletic teamwear for teams, schools, clubs, and uniform dealers in the United States and Canada.",
      "areaServed": ["US", "CA"],
      "brand": "Shak Gears"
    }
    </script>"""


def breadcrumb_schema(crumbs) -> str:
    items = []
    for index, (label, href) in enumerate(crumbs, start=1):
        url = SITE + (href or "")
        items.append(
            f'{{"@type":"ListItem","position":{index},"name":"{label}","item":"{url}"}}'
        )
    joined = ",".join(items)
    return f"""<script type="application/ld+json">
    {{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{joined}]}}
    </script>"""


def write_page(page: dict) -> None:
    path = page["path"]
    if path == "/":
        target = ROOT / "index.html"
    elif path.endswith(".html"):
        target = ROOT / path.lstrip("/")
    else:
        target = ROOT / path.strip("/") / "index.html"
    target.parent.mkdir(parents=True, exist_ok=True)
    target.write_text(layout(page), encoding="utf-8")
    PAGES.append(page)


def product_cards(prefix: str) -> str:
    cards = []
    for item in PRODUCTS:
        cards.append(
            f'''<a class="card" href="{prefix}products/{item["slug"]}/">
              <div class="icon">{item["mark"]}</div>
              <h3>{item["name"]}</h3>
              <p>{item["short"]}</p>
            </a>'''
        )
    return "\n".join(cards)


def build() -> None:
    home_schema = org_schema() + """
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Shak Gears",
      "url": "https://shakgears.com/"
    }
    </script>"""
    write_page(
        {
            "path": "/",
            "title": "Custom Sports Uniforms & Teamwear | Shak Gears",
            "description": "Shak Gears makes custom soccer, basketball, cricket, and baseball uniforms, plus tracksuits, running shorts, hoodies, and polo shirts for teams in the United States and Canada.",
            "schema": home_schema,
            "body": f"""
      <section class="hero">
        <div class="wrap hero-grid">
          <div>
            <p class="eyebrow">Athletic teamwear</p>
            <h1>Custom uniforms for teams that want one clear look.</h1>
            <p class="lede">Shak Gears supplies custom soccer, basketball, cricket, and baseball uniforms, along with tracksuits, running shorts, hoodies, and polo shirts. We work with teams, schools, clubs, and uniform dealers across the United States and Canada.</p>
            <div class="hero-actions">
              <a class="button" href="quote/">Get team pricing</a>
              <a class="button secondary" href="products/">View products</a>
            </div>
          </div>
          <aside class="hero-card">
            <h2>What you can customize</h2>
            <ul>
              <li>Team colors, logos, names, and numbers</li>
              <li>Game uniforms and matching warm-up apparel</li>
              <li>Youth and adult team orders</li>
              <li>Direct orders for teams and dealer partnerships</li>
            </ul>
          </aside>
        </div>
      </section>
      <section class="section">
        <div class="wrap">
          <div class="section-head">
            <p class="eyebrow">Products</p>
            <h2>Uniforms and team apparel</h2>
            <p>Start with the product your team needs, then add matching pieces for travel, training, and staff.</p>
          </div>
          <div class="card-grid">{product_cards("")}</div>
        </div>
      </section>
      <section class="section alt">
        <div class="wrap">
          <div class="section-head">
            <p class="eyebrow">How it works</p>
            <h2>From roster to finished kit</h2>
          </div>
          <div class="steps">
            <article class="step"><h3>Share the brief</h3><p>Tell us the sport, roster, colors, and deadline.</p></article>
            <article class="step"><h3>Review the design</h3><p>Confirm logos, names, numbers, and sizing notes.</p></article>
            <article class="step"><h3>Approve the order</h3><p>Lock the quantities and details before production.</p></article>
            <article class="step"><h3>Receive the kit</h3><p>Production timing is confirmed with the quote.</p></article>
          </div>
        </div>
      </section>
      <section class="section">
        <div class="wrap split">
          <div class="prose">
            <p class="eyebrow">Who we serve</p>
            <h2>Built for teams, schools, clubs, and dealers</h2>
            <p>The North American sales focus is direct work with coaches, team managers, club owners, athletic directors, and league administrators, plus uniform dealers who need a manufacturing partner.</p>
            <p>Priority markets include basketball and baseball programs, with soccer and cricket kits for clubs and schools that want fully customized teamwear.</p>
          </div>
          <aside class="panel" style="padding:24px">
            <h3>Markets</h3>
            <p>United States and Canada. Early geographic focus includes Texas, Florida, California, New York, Illinois, Georgia, Ontario, and British Columbia.</p>
            <a class="button" href="schools-clubs/">Schools and clubs</a>
          </aside>
        </div>
      </section>
""",
        }
    )

    write_page(
        {
            "path": "/products/",
            "title": "Team Uniforms and Athletic Apparel | Shak Gears",
            "description": "Browse Shak Gears products: soccer, basketball, cricket, and baseball uniforms, tracksuits, running shorts, hoodies, and polo shirts.",
            "crumbs": [("Home", "/"), ("Products", "/products/")],
            "schema": breadcrumb_schema([("Home", "/"), ("Products", "/products/")]),
            "body": f"""
      <section class="page-hero"><div class="wrap">
        <ol class="breadcrumbs"><li><a href="../">Home</a></li><li>Products</li></ol>
        <p class="eyebrow">Catalog</p>
        <h1>Products</h1>
        <p class="lede">Each product can be quoted with team colors, logos, names, and numbers. Separate catalog pages keep every sport and apparel category easy to review.</p>
      </div></section>
      <section class="section"><div class="wrap card-grid">{product_cards("../")}</div></section>
""",
        }
    )

    for item in PRODUCTS:
        crumbs = [("Home", "/"), ("Products", "/products/"), (item["name"], f"/products/{item['slug']}/")]
        write_page(
            {
                "path": f"/products/{item['slug']}/",
                "title": f"Custom {item['name']} | Shak Gears",
                "description": item["short"] + " Serving teams and dealers in the United States and Canada.",
                "crumbs": crumbs,
                "schema": breadcrumb_schema(crumbs)
                + f"""
    <script type="application/ld+json">
    {{
      "@context": "https://schema.org",
      "@type": "Product",
      "name": "Custom {item["name"]}",
      "brand": {{"@type": "Brand", "name": "Shak Gears"}},
      "description": "{item["short"]}",
      "category": "Athletic teamwear",
      "url": "https://shakgears.com/products/{item["slug"]}/"
    }}
    </script>""",
                "body": f"""
      <section class="page-hero"><div class="wrap">
        <ol class="breadcrumbs"><li><a href="../../">Home</a></li><li><a href="../">Products</a></li><li>{item["name"]}</li></ol>
        <p class="eyebrow">Custom teamwear</p>
        <h1>{item["name"]}</h1>
        <p class="lede">{item["short"]}</p>
      </div></section>
      <section class="section"><div class="wrap split">
        <div class="prose">
          <h2>Made for {item["audience"]}</h2>
          <p>{item["details"]}</p>
          <p>Orders can be customized with team logos, colors, player names, numbers, and a design built around the team. Youth and adult sizing needs should be listed with the roster.</p>
          <h2>How to start</h2>
          <p>Send the sport or product, approximate quantity, colors, and any artwork you already have. Shak Gears will use that brief to prepare design direction and pricing. Minimums, production time, and shipping time are confirmed on the quote, because those details depend on the order.</p>
          <div class="hero-actions">
            <a class="button" href="../../quote/">Request a quote</a>
            <a class="button secondary" href="../../size-charts/">Sizing guidance</a>
          </div>
        </div>
        <aside class="panel product-panel">
          <div class="kit-art" aria-hidden="true">
            <span>{item["mark"]}</span>
            <strong>{item["name"]}</strong>
          </div>
          <h3>Include in your request</h3>
          <ul>
            <li>Team or organization name</li>
            <li>Product and quantity</li>
            <li>Colors, logo, names, and numbers</li>
            <li>Country and need-by date</li>
          </ul>
        </aside>
      </div></section>
""",
            }
        )

    simple_pages = [
        (
            "/about/",
            "About Shak Gears | Athletic Teamwear",
            "Shak Gears is an athletic teamwear company supplying custom uniforms and apparel to teams, schools, clubs, and dealers in the United States and Canada.",
            "About Shak Gears",
            """
            <p>Shak Gears Athletic Teamwear supplies custom sports uniforms and team apparel. The work is aimed at teams, schools, clubs, sports organizations, and uniform dealers in the United States and Canada.</p>
            <p>The product line centers on soccer uniforms, basketball uniforms, cricket uniforms, baseball uniforms, tracksuits, running shorts, hoodies, and polo shirts. Each order can be customized with team logos, colors, player names, numbers, and a design specific to the team.</p>
            <p>The sales approach is direct partnership with coaches, team managers, club owners, athletic directors, and league administrators, with a second path for dealers and distributors who need wholesale teamwear.</p>
            """,
        ),
        (
            "/custom-uniforms/",
            "Custom Sports Uniforms | Shak Gears",
            "Order custom sports uniforms with team colors, logos, names, and numbers from Shak Gears.",
            "Custom sports uniforms",
            """
            <p>Custom uniforms are built around the team, not a one-size catalog print. Coaches and managers can specify colors, crest, sponsor marks, names, and numbers.</p>
            <p>Shak Gears can start from a finished design or from a short brief. The useful details are the sport, roster size, color preferences, and the date the uniforms are needed.</p>
            <p>Matching apparel such as tracksuits, hoodies, and polos can be quoted with the game uniform so the team look stays consistent.</p>
            """,
        ),
        (
            "/sublimated-uniforms/",
            "Sublimated Team Uniforms | Shak Gears",
            "Learn how fully customized sublimated sportswear is used for Shak Gears team uniforms.",
            "Sublimated uniforms",
            """
            <p>Shak Gears specializes in fully customized sublimated sportswear. Sublimation is used when a team wants color, pattern, and marks built into the garment rather than added as a simple one-color print.</p>
            <p>That process suits uniforms that need gradients, all-over patterns, and repeated logos without a heavy surface print. Final fabric and construction details are confirmed for each order.</p>
            <p>If you already have artwork, include it with the quote request. If you do not, describe the team colors and the look you want.</p>
            """,
        ),
        (
            "/team-packages/",
            "Team Uniform Packages | Shak Gears",
            "Plan a full team package with game uniforms and matching tracksuits, hoodies, shorts, and polos.",
            "Team uniform packages",
            """
            <p>A team package keeps game day and travel apparel in one order. A typical brief might include uniforms plus tracksuits or hoodies for warm-ups, and polo shirts for coaches.</p>
            <p>Packages are quoted from the roster and the pieces each group needs. Schools, clubs, and dealers can request one combined quote instead of separate product conversations.</p>
            """,
        ),
        (
            "/schools-clubs/",
            "Uniforms for Schools, Clubs, and Teams | Shak Gears",
            "Shak Gears works with coaches, athletic directors, club owners, and league administrators in the United States and Canada.",
            "Schools, clubs, and teams",
            """
            <p>Direct team orders are the first sales path. The people who usually start a uniform order are coaches, team managers, club owners, athletic directors, and league administrators.</p>
            <p>Basketball and baseball programs are priority segments, including youth leagues, AAU teams, travel baseball, Little League organizations, and high school teams. Soccer and cricket clubs and school teams can order the same way.</p>
            <p>Share the season calendar early. Production and shipping timing are confirmed after the design and roster are clear.</p>
            """,
        ),
        (
            "/dealers/",
            "Uniform Dealer Partnerships | Shak Gears",
            "Uniform dealers and distributors in the United States and Canada can request wholesale teamwear information from Shak Gears.",
            "Dealer partnerships",
            """
            <p>The second sales path is for uniform dealers, distributors, and sporting-goods buyers who need a manufacturing partner for custom teamwear.</p>
            <p>Dealer conversations usually cover product range, customization, sample review, wholesale pricing, and repeat seasonal orders. A price list and samples are prepared for qualified dealer discussions.</p>
            <p>Use the quote form and note that you are a dealer or distributor so the request is handled as a wholesale inquiry.</p>
            """,
        ),
        (
            "/how-to-order/",
            "How to Order Custom Uniforms | Shak Gears",
            "See how to request custom Shak Gears uniforms, from the first brief through design approval.",
            "How to order",
            """
            <ol>
              <li>Send a quote request with the organization, product, quantity, country, and design notes.</li>
              <li>Review colors, logos, names, numbers, and sizing needs.</li>
              <li>Approve the design and roster before production.</li>
              <li>Confirm production timing and delivery details on the quote.</li>
            </ol>
            <p>Have artwork, a logo file, or a reference uniform ready if you have one. If not, describe the colors and the look you want.</p>
            """,
        ),
        (
            "/size-charts/",
            "Uniform Sizing Guidance | Shak Gears",
            "How Shak Gears handles uniform sizing for teams in the United States and Canada.",
            "Size charts",
            """
            <p>North American team orders need clear sizing. The sales process uses size charts in inches and centimeters, confirmed for the product being ordered.</p>
            <p>Official garment measurements are issued with the quote for the selected product. Do not rely on a generic chart from another brand, because fit changes by uniform style.</p>
            <h2>What to collect from the roster</h2>
            <ul>
              <li>Player name and number</li>
              <li>Youth or adult size request</li>
              <li>Any fit notes for jerseys, shorts, pants, or outer layers</li>
            </ul>
            <p>If a player falls between sizes, note that on the roster so it can be reviewed before production.</p>
            """,
        ),
        (
            "/catalogs/",
            "Product Catalogs | Shak Gears",
            "Shak Gears product catalogs are organized by sport and apparel category for teams and dealers.",
            "Catalogs",
            """
            <p>Catalogs are organized by product rather than one combined book. That makes it easier for a coach or dealer to review only the category they need.</p>
            <ul>
              <li><a href="../products/soccer-uniforms/">Soccer uniforms</a></li>
              <li><a href="../products/basketball-uniforms/">Basketball uniforms</a></li>
              <li><a href="../products/cricket-uniforms/">Cricket uniforms</a></li>
              <li><a href="../products/baseball-uniforms/">Baseball uniforms</a></li>
              <li><a href="../products/tracksuits/">Tracksuits</a></li>
              <li><a href="../products/running-shorts/">Running shorts</a></li>
              <li><a href="../products/hoodies/">Hoodies</a></li>
              <li><a href="../products/polo-shirts/">Polo shirts</a></li>
            </ul>
            <p>Printed or PDF catalogs, size charts, and wholesale sheets are part of the sales package and can be requested with a quote.</p>
            """,
        ),
        (
            "/gallery/",
            "Teamwear Gallery | Shak Gears",
            "See the Shak Gears product range for custom uniforms and athletic teamwear.",
            "Gallery",
            """
            <p>This gallery shows the product categories Shak Gears quotes. Finished customer photography is added as approved order photos become available.</p>
            <div class="card-grid">
              <article class="card"><div class="icon">SK</div><h3>Game uniforms</h3><p>Soccer, basketball, cricket, and baseball kits.</p></article>
              <article class="card"><div class="icon">TR</div><h3>Travel layers</h3><p>Tracksuits and hoodies for warm-ups and team travel.</p></article>
              <article class="card"><div class="icon">RS</div><h3>Training pieces</h3><p>Running shorts for practice and events.</p></article>
              <article class="card"><div class="icon">PL</div><h3>Staff apparel</h3><p>Polo shirts for coaches and team presentation.</p></article>
            </div>
            """,
        ),
        (
            "/resources/",
            "Team Uniform Resources | Shak Gears",
            "Guides for ordering custom team uniforms and sublimated teamwear in the United States and Canada.",
            "Resources",
            """
            <div class="card-grid">
              <a class="card" href="sublimated-teamwear/"><h3>What sublimated teamwear means</h3><p>A plain-language guide to customized sublimated uniforms.</p></a>
              <a class="card" href="ordering-team-uniforms/"><h3>How teams should prepare an order</h3><p>The roster, artwork, and sizing details that make a quote accurate.</p></a>
            </div>
            """,
        ),
        (
            "/resources/sublimated-teamwear/",
            "What Is Sublimated Teamwear? | Shak Gears",
            "A short guide to sublimated custom uniforms for teams, schools, and clubs.",
            "What sublimated teamwear means",
            """
            <p>Sublimated teamwear is custom sportswear where the design is part of the fabric, which suits full-color uniforms, names, numbers, and repeating team marks.</p>
            <p>Teams usually choose this route when they want a uniform that looks the same across the roster and can be matched with hoodies, tracksuits, or other layers.</p>
            <p>Shak Gears uses this approach for fully customized sportswear. Share your artwork or a description of the design when you request a quote.</p>
            """,
        ),
        (
            "/resources/ordering-team-uniforms/",
            "How to Prepare a Team Uniform Order | Shak Gears",
            "What coaches and managers should gather before requesting custom uniforms from Shak Gears.",
            "How to prepare a team uniform order",
            """
            <p>A clear brief gets a clearer quote. Before you order, collect the organization name, sport, quantity, country, colors, and the date you need the uniforms.</p>
            <p>Add logo files if you have them, plus a roster with names, numbers, and sizes. If the order is for a dealer, say so, because wholesale requests are handled differently from a single team order.</p>
            <p>Youth and adult sizing should be separated. Note any player who needs a size outside the usual roster range.</p>
            """,
        ),
        (
            "/usa-canada/",
            "Teamwear for the United States and Canada | Shak Gears",
            "Shak Gears supplies custom athletic teamwear to teams, schools, clubs, and dealers in the United States and Canada.",
            "United States and Canada",
            """
            <p>Shak Gears sells to the United States and Canada. The customer base includes teams, schools, clubs, sports organizations, and uniform dealers.</p>
            <p>Early market focus includes Texas, Florida, California, New York, Illinois, and Georgia in the United States, and Ontario and British Columbia in Canada.</p>
            <p>Basketball and baseball are priority uniform categories. Soccer and cricket uniforms, plus tracksuits, shorts, hoodies, and polos, complete the core range.</p>
            """,
        ),
    ]

    for path, title, description, heading, content in simple_pages:
        crumbs = [("Home", "/"), (heading, path)]
        prefix_home = "../" * path.strip("/").count("/")
        # content links are written for depth; leave as provided for nested resource pages
        write_page(
            {
                "path": path,
                "title": title,
                "description": description,
                "crumbs": crumbs,
                "schema": breadcrumb_schema(crumbs),
                "body": f"""
      <section class="page-hero"><div class="wrap">
        <ol class="breadcrumbs"><li><a href="{prefix_home or "../"}">Home</a></li><li>{heading}</li></ol>
        <p class="eyebrow">Shak Gears</p>
        <h1>{heading}</h1>
      </div></section>
      <section class="section"><div class="wrap prose">{content}</div></section>
""",
            }
        )

    faq_items = [
        ("Who does Shak Gears sell to?", "Teams, schools, clubs, sports organizations, and uniform dealers in the United States and Canada."),
        ("What products can I order?", "Soccer uniforms, basketball uniforms, cricket uniforms, baseball uniforms, tracksuits, running shorts, hoodies, and polo shirts."),
        ("Can uniforms be customized?", "Yes. Orders can include team logos, colors, player names, numbers, and a custom design."),
        ("Do you work with dealers?", "Yes. Dealers and distributors can request wholesale information through the quote form."),
        ("Where are size charts?", "Product size charts in inches and centimeters are confirmed with the quote. The sizing page explains what roster details to collect."),
        ("What are the minimum order and turnaround time?", "Those details depend on the product and order. They are confirmed when the quote is prepared."),
        ("How do I request pricing?", "Use the quote form with the organization, product, quantity, country, and design notes."),
    ]
    faq_html = "".join(
        f"<details><summary>{q}</summary><p>{a}</p></details>" for q, a in faq_items
    )
    faq_schema_items = ",".join(
        '{"@type":"Question","name":"%s","acceptedAnswer":{"@type":"Answer","text":"%s"}}' % (q, a)
        for q, a in faq_items
    )
    write_page(
        {
            "path": "/faq/",
            "title": "Frequently Asked Questions | Shak Gears",
            "description": "Answers about Shak Gears custom uniforms, products, dealers, sizing, and quote requests.",
            "schema": breadcrumb_schema([("Home", "/"), ("FAQ", "/faq/")])
            + f'<script type="application/ld+json">{{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{faq_schema_items}]}}</script>',
            "body": f"""
      <section class="page-hero"><div class="wrap">
        <ol class="breadcrumbs"><li><a href="../">Home</a></li><li>FAQ</li></ol>
        <h1>Frequently asked questions</h1>
      </div></section>
      <section class="section"><div class="wrap faq">{faq_html}</div></section>
""",
        }
    )

    form = """
      <form data-quote-form>
        <label>Name <input name="name" autocomplete="name" required /></label>
        <label>Organization <input name="organization" required /></label>
        <label>Role
          <select name="role">
            <option value="">Select a role</option>
            <option>Coach or team manager</option>
            <option>Athletic director</option>
            <option>Club owner</option>
            <option>Dealer or distributor</option>
            <option>Other</option>
          </select>
        </label>
        <label>Email <input type="email" name="email" autocomplete="email" required /></label>
        <label>Country
          <select name="country" required>
            <option value="">Select a country</option>
            <option>United States</option>
            <option>Canada</option>
          </select>
        </label>
        <label>Product
          <select name="product" required>
            <option value="">Select a product</option>
            <option>Soccer uniforms</option>
            <option>Basketball uniforms</option>
            <option>Cricket uniforms</option>
            <option>Baseball uniforms</option>
            <option>Tracksuits</option>
            <option>Running shorts</option>
            <option>Hoodies</option>
            <option>Polo shirts</option>
            <option>Team package</option>
          </select>
        </label>
        <label>Quantity <input name="quantity" inputmode="numeric" /></label>
        <label>Colors, logo, and notes <textarea name="notes"></textarea></label>
        <button class="button" type="submit">Prepare quote request</button>
        <div class="notice" data-quote-result hidden></div>
      </form>
    """
    write_page(
        {
            "path": "/quote/",
            "title": "Request a Team Uniform Quote | Shak Gears",
            "description": "Request custom uniform pricing from Shak Gears for teams and dealers in the United States and Canada.",
            "schema": breadcrumb_schema([("Home", "/"), ("Get a quote", "/quote/")]),
            "body": f"""
      <section class="page-hero"><div class="wrap">
        <ol class="breadcrumbs"><li><a href="../">Home</a></li><li>Get a quote</li></ol>
        <h1>Get a quote</h1>
        <p class="lede">Tell us about the team or dealer order. Include the product, quantity, country, and any artwork you already have.</p>
      </div></section>
      <section class="section"><div class="wrap split">
        <div>{form}</div>
        <aside class="panel" style="padding:24px">
          <h2>Before you send</h2>
          <p>Phone, email, and WhatsApp details are not published on this site yet. The form prepares a complete request so nothing important is missing when those contact details are added.</p>
          <p>Dealers should choose the dealer role so the request can be treated as a wholesale inquiry.</p>
        </aside>
      </div></section>
""",
        }
    )
    write_page(
        {
            "path": "/contact/",
            "title": "Contact Shak Gears | Team Uniform Quotes",
            "description": "Contact Shak Gears about custom team uniforms for the United States and Canada.",
            "schema": breadcrumb_schema([("Home", "/"), ("Contact", "/contact/")]),
            "body": """
      <section class="page-hero"><div class="wrap">
        <ol class="breadcrumbs"><li><a href="../">Home</a></li><li>Contact</li></ol>
        <h1>Contact</h1>
        <p class="lede">Start with a quote request. Include the organization, product, quantity, country, and design notes.</p>
      </div></section>
      <section class="section"><div class="wrap split">
        <div class="prose">
          <h2>How to reach Shak Gears</h2>
          <p>A public phone number, email address, and WhatsApp number are not published on this website yet. Until those details are added, use the quote form to prepare a complete request.</p>
          <p>Teams, schools, clubs, and dealers in the United States and Canada can use the same form. Dealers should mark the request as a wholesale inquiry.</p>
          <a class="button" href="../quote/">Open the quote form</a>
        </div>
        <aside class="panel" style="padding:24px">
          <h2>What to include</h2>
          <ul>
            <li>Organization and role</li>
            <li>Product and quantity</li>
            <li>Country</li>
            <li>Colors, logo, names, and numbers</li>
          </ul>
        </aside>
      </div></section>
""",
        }
    )

    sitemap_links = [
        ("/", "Home"),
        ("/products/", "Products"),
        *[(f"/products/{item['slug']}/", item["name"]) for item in PRODUCTS],
        ("/about/", "About"),
        ("/custom-uniforms/", "Custom uniforms"),
        ("/sublimated-uniforms/", "Sublimated uniforms"),
        ("/team-packages/", "Team packages"),
        ("/schools-clubs/", "Schools and clubs"),
        ("/dealers/", "Dealers"),
        ("/usa-canada/", "United States and Canada"),
        ("/how-to-order/", "How to order"),
        ("/size-charts/", "Size charts"),
        ("/catalogs/", "Catalogs"),
        ("/gallery/", "Gallery"),
        ("/resources/", "Resources"),
        ("/resources/sublimated-teamwear/", "Sublimated teamwear guide"),
        ("/resources/ordering-team-uniforms/", "Ordering guide"),
        ("/faq/", "FAQ"),
        ("/quote/", "Quote"),
        ("/contact/", "Contact"),
    ]
    write_page(
        {
            "path": "/sitemap/",
            "title": "Sitemap | Shak Gears",
            "description": "Sitemap of Shak Gears product, company, and ordering pages.",
            "body": "<section class='page-hero'><div class='wrap'><h1>Sitemap</h1></div></section><section class='section'><div class='wrap prose'><ul>"
            + "".join(f'<li><a href="..{href}">{label}</a></li>' for href, label in sitemap_links)
            + "</ul></div></section>",
        }
    )

    # 404
    write_page(
        {
            "path": "/404.html",
            "title": "Page not found | Shak Gears",
            "description": "The requested Shak Gears page could not be found.",
            "body": """
      <section class="section"><div class="wrap prose">
        <h1>Page not found</h1>
        <p>That page is not on the Shak Gears site.</p>
        <p><a class="button" href="/">Back to home</a></p>
      </div></section>
""",
        }
    )

    urls = ["https://shakgears.com/"]
    for page in PAGES:
        if page["path"] not in ("/", "/404.html"):
            urls.append(SITE + page["path"])
    sitemap = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">']
    for url in urls:
        sitemap.append(f"  <url><loc>{url}</loc></url>")
    sitemap.append("</urlset>")
    (ROOT / "sitemap.xml").write_text("\n".join(sitemap) + "\n", encoding="utf-8")

    (ROOT / "robots.txt").write_text(
        """User-agent: *
Allow: /

User-agent: GPTBot
Allow: /

User-agent: ChatGPT-User
Allow: /

User-agent: Google-Extended
Allow: /

User-agent: PerplexityBot
Allow: /

User-agent: ClaudeBot
Allow: /

Sitemap: https://shakgears.com/sitemap.xml
""",
        encoding="utf-8",
    )

    llms = """# Shak Gears

> Custom athletic teamwear for teams, schools, clubs, and uniform dealers in the United States and Canada.

Shak Gears Athletic Teamwear supplies custom sports uniforms and team apparel. Core products are soccer uniforms, basketball uniforms, cricket uniforms, baseball uniforms, tracksuits, running shorts, hoodies, and polo shirts.

Orders can be customized with team logos, colors, player names, numbers, and unique designs. The company works directly with coaches, team managers, club owners, athletic directors, and league administrators, and also supports uniform dealers and distributors.

## Key pages
- [Home](https://shakgears.com/)
- [Products](https://shakgears.com/products/)
- [Soccer uniforms](https://shakgears.com/products/soccer-uniforms/)
- [Basketball uniforms](https://shakgears.com/products/basketball-uniforms/)
- [Cricket uniforms](https://shakgears.com/products/cricket-uniforms/)
- [Baseball uniforms](https://shakgears.com/products/baseball-uniforms/)
- [About](https://shakgears.com/about/)
- [How to order](https://shakgears.com/how-to-order/)
- [FAQ](https://shakgears.com/faq/)
- [Quote](https://shakgears.com/quote/)

## Facts
- Markets: United States and Canada
- Customization: logos, colors, names, numbers, and custom designs
- Pricing, minimums, and production timing are confirmed on a quote
- Public phone and email are not published on the website yet
"""
    (ROOT / "llms.txt").write_text(llms, encoding="utf-8")
    (ROOT / "llms-full.txt").write_text(
        llms
        + """
## Product notes
- Soccer uniforms: clubs, schools, and leagues; kits can include jerseys, shorts, and warm-ups.
- Basketball uniforms: youth leagues, AAU teams, high schools, colleges, and academies.
- Cricket uniforms: clubs, schools, and league teams.
- Baseball uniforms: travel teams, Little League organizations, high schools, and academies.
- Tracksuits, running shorts, hoodies, and polo shirts can be matched to the team look.

## Ordering
Share the organization, product, quantity, country, colors, artwork, and need-by date. Size charts are confirmed with the quote.
""",
        encoding="utf-8",
    )


if __name__ == "__main__":
    build()
    print(f"Wrote {len(PAGES)} pages")
