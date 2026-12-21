<?php
declare(strict_types=1);

function sg_nav_products(array $content): array
{
    return sg_products($content);
}

function sg_header(array $content, string $title, string $description, string $canonical, string $active = ''): void
{
    $site = sg_site($content);
    $logo = sg_asset_url($site['logo'] ?? 'assets/logo.png', '/assets/logo.png');
    $phone = trim((string) ($site['phone'] ?? ''));
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= sg_h($title) ?></title>
  <meta name="description" content="<?= sg_h($description) ?>">
  <link rel="canonical" href="<?= sg_h($canonical) ?>">
  <meta name="robots" content="index, follow">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Shak Gears">
  <meta property="og:title" content="<?= sg_h($title) ?>">
  <meta property="og:description" content="<?= sg_h($description) ?>">
  <meta property="og:url" content="<?= sg_h($canonical) ?>">
  <meta property="og:image" content="https://shakgears.com/assets/logo.png">
  <link rel="icon" href="/assets/logo.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css?v=24">
  <script type="application/ld+json"><?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => 'Shak Gears',
      'url' => 'https://shakgears.com/',
      'logo' => 'https://shakgears.com/assets/logo.png',
      'areaServed' => ['US', 'CA'],
      'description' => $site['footer_blurb'] ?? '',
  ], JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
  <a class="skip-link" href="#content">Skip to content</a>
  <div class="topbar">
    <div class="wrap topbar-row">
      <form class="search" action="/products/" method="get" role="search">
        <label class="sr-only" for="site-search">Search products</label>
        <input id="site-search" name="q" type="search" placeholder="Search products">
        <button type="submit">Search</button>
      </form>
      <a class="brand" href="/">
        <img src="<?= sg_h($logo) ?>" alt="Shak Gears Athletic Teamwear" width="168" height="110">
      </a>
      <div class="topbar-cta">
        <?php if ($phone !== ''): ?>
          <a href="tel:<?= sg_h(preg_replace('/\s+/', '', $phone)) ?>"><span>Call us</span><strong><?= sg_h($phone) ?></strong></a>
        <?php else: ?>
          <a href="/quote/"><span>Team orders</span><strong>Request a quote</strong></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <header class="site-header">
    <div class="wrap header-row">
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">Menu</button>
      <nav class="site-nav" id="site-nav" aria-label="Primary">
        <a href="/"<?= $active === 'home' ? ' aria-current="page"' : '' ?>>Home</a>
        <details class="nav-drop">
          <summary>About Us</summary>
          <div class="drop-panel">
            <a href="/about/">About Shak Gears</a>
            <a href="/sublimated-uniforms/">Sublimated uniforms</a>
            <a href="/schools-clubs/">Schools and clubs</a>
            <a href="/dealers/">Dealers</a>
            <a href="/testimonials/">Testimonials</a>
            <a href="/resources/">Blog and guides</a>
          </div>
        </details>
        <details class="nav-drop mega">
          <summary>Custom Uniforms</summary>
          <div class="mega-panel">
            <div class="mega-list">
              <?php foreach (sg_nav_products($content) as $product): ?>
                <a href="/products/<?= sg_h($product['slug']) ?>/"><?= sg_h($product['name']) ?></a>
              <?php endforeach; ?>
              <a href="/warm-ups/">Warm-up gear</a>
              <a href="/design/">Design your own uniform</a>
            </div>
            <div class="mega-thumbs">
              <?php foreach (array_slice(sg_nav_products($content), 0, 4) as $product): ?>
                <a href="/products/<?= sg_h($product['slug']) ?>/">
                  <img src="<?= sg_h(sg_asset_url($product['image'] ?? '', '/assets/kits/' . $product['slug'] . '.svg')) ?>" alt="">
                  <span><?= sg_h($product['name']) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </details>
        <details class="nav-drop">
          <summary>Size Charts</summary>
          <div class="drop-panel">
            <a href="/size-charts/">All size charts</a>
            <a href="/size-charts/basketball/">Basketball</a>
            <a href="/size-charts/soccer/">Soccer</a>
            <a href="/size-charts/cricket/">Cricket</a>
            <a href="/size-charts/baseball/">Baseball</a>
          </div>
        </details>
        <a href="/catalogs/">Catalogs</a>
        <a href="/gallery/">Uniform Gallery</a>
        <a href="/contact/">Contact Us</a>
        <a class="button" href="/quote/">Customize Your Uniform</a>
      </nav>
    </div>
  </header>
  <main id="content">
    <?php
}

function sg_footer(array $content): void
{
    $site = sg_site($content);
    $logo = sg_asset_url($site['logo'] ?? 'assets/logo.png', '/assets/logo.png');
    ?>
  </main>
  <footer class="site-footer">
    <div class="wrap footer-grid">
      <div>
        <img class="footer-logo" src="<?= sg_h($logo) ?>" alt="Shak Gears" width="150" height="98">
        <p><?= sg_h($site['footer_blurb'] ?? '') ?></p>
      </div>
      <div>
        <h2>Contact Info</h2>
        <ul>
          <?php if (!empty($site['address'])): ?><li><?= sg_h($site['address']) ?></li><?php endif; ?>
          <?php if (!empty($site['phone'])): ?><li><?= sg_h($site['phone']) ?></li><?php endif; ?>
          <?php if (!empty($site['email'])): ?><li><a href="mailto:<?= sg_h($site['email']) ?>"><?= sg_h($site['email']) ?></a></li><?php endif; ?>
          <li><a href="/quote/">Request team pricing</a></li>
          <li><a href="/contact/">Contact</a></li>
        </ul>
      </div>
      <div>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="/products/soccer-uniforms/">Soccer</a></li>
          <li><a href="/products/basketball-uniforms/">Basketball</a></li>
          <li><a href="/products/cricket-uniforms/">Cricket</a></li>
          <li><a href="/products/baseball-uniforms/">Baseball</a></li>
          <li><a href="/faq/">FAQ</a></li>
          <li><a href="/sitemap/">Sitemap</a></li>
        </ul>
      </div>
      <div>
        <h2>About Us</h2>
        <p>Shak Gears makes custom uniforms and team apparel for the United States and Canada. Logos, colors, names, and numbers are confirmed on the quote.</p>
        <a class="button" href="/quote/">Get a quote</a>
      </div>
    </div>
    <div class="wrap legal">© <?= date('Y') ?> Shak Gears Athletic Teamwear. <a href="/admin/">Admin</a></div>
  </footer>
  <script src="/js/viewer3d.js?v=10"></script>
  <script src="/js/main.js"></script>
  <?php if (str_contains((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '/design/')): ?>
    <script src="/js/kit-body.js?v=19"></script>
    <script src="/js/design.js?v=13"></script>
  <?php endif; ?>
</body>
</html>
    <?php
}

function sg_breadcrumbs(array $crumbs): void
{
    echo '<nav class="breadcrumbs wrap" aria-label="Breadcrumb"><a href="/">Home</a>';
    foreach ($crumbs as $crumb) {
        echo '<span>/</span>';
        if (!empty($crumb['href'])) {
            echo '<a href="' . sg_h($crumb['href']) . '">' . sg_h($crumb['label']) . '</a>';
        } else {
            echo '<span>' . sg_h($crumb['label']) . '</span>';
        }
    }
    echo '</nav>';
}
