<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/quote-form.php';

sg_start_session();
$content = sg_content();
sg_handle_quote($content);

$script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$slug = trim(dirname($script), '/');
if ($slug === '' || $slug === '.') {
    $slug = 'home';
}

$site = sg_site($content);

function sg_product_card(array $product): void
{
    $image = sg_asset_url($product['image'] ?? '', '/assets/kits/' . ($product['slug'] ?? '') . '.svg');
    ?>
    <a class="product-card" href="/products/<?= sg_h($product['slug']) ?>/">
      <img src="<?= sg_h($image) ?>" alt="<?= sg_h($product['name']) ?>">
      <h3><?= sg_h($product['name']) ?></h3>
      <span>Get team pricing</span>
    </a>
    <?php
}

function sg_shop_sidebar(array $content, string $current = ''): void
{
    ?>
    <aside class="shop-side">
      <h2>Custom Uniforms</h2>
      <ul>
        <li><a href="/products/"<?= $current === '' ? ' aria-current="page"' : '' ?>>All products</a></li>
        <?php foreach (sg_products($content) as $product): ?>
          <li><a href="/products/<?= sg_h($product['slug']) ?>/"<?= $current === $product['slug'] ? ' aria-current="page"' : '' ?>><?= sg_h($product['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="button" href="/quote/">Get team pricing</a>
    </aside>
    <?php
}

if ($slug === 'home') {
    $home = $content['home'] ?? [];
    $hero = sg_asset_url($home['hero_image'] ?? '', '/assets/hero.svg');
    sg_header($content, $home['title'] ?? 'Shak Gears', $home['description'] ?? '', 'https://shakgears.com/', 'home');
    ?>
    <section class="hero-banner">
      <div class="wrap hero-split">
        <div>
          <p class="eyebrow"><?= sg_h($home['eyebrow'] ?? '') ?></p>
          <h1><?= sg_h($home['heading'] ?? '') ?></h1>
          <p><?= sg_h($home['lede'] ?? '') ?></p>
          <div class="hero-actions">
            <a class="button" href="/quote/">Customize your uniform</a>
            <a class="button secondary" href="/products/">View products</a>
          </div>
        </div>
        <img src="<?= sg_h($hero) ?>" alt="<?= sg_h($home['hero_alt'] ?? 'Custom team uniforms') ?>">
      </div>
    </section>
    <section class="value-strip">
      <div class="wrap value-grid">
        <?php foreach ($home['values'] ?? [] as $value): ?>
          <article>
            <h2><?= sg_h($value['title']) ?></h2>
            <p><?= sg_h($value['text']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
    <section class="section">
      <div class="wrap">
        <div class="section-head">
          <p class="eyebrow">Shop by sport</p>
          <h2><?= sg_h($home['products_heading'] ?? 'Uniforms and team apparel') ?></h2>
        </div>
        <div class="sport-grid">
          <?php foreach (sg_products($content) as $product) { sg_product_card($product); } ?>
        </div>
      </div>
    </section>
    <section class="section alt">
      <div class="wrap split">
        <div>
          <p class="eyebrow">Team orders</p>
          <h2><?= sg_h($home['order_heading'] ?? '') ?></h2>
          <?= sg_paragraphs((string) ($home['order_text'] ?? '')) ?>
        </div>
        <div class="panel">
          <h2>Customize and quote</h2>
          <?php sg_quote_form($content); ?>
        </div>
      </div>
    </section>
    <section class="section">
      <div class="wrap split">
        <div>
          <p class="eyebrow">Design</p>
          <h2>Preview a team look before you request a quote</h2>
          <p>Choose a product, colors, team name, and number. The preview is a starting point for the quote, not a final production file.</p>
          <a class="button" href="/design/">Design uniform</a>
        </div>
        <img class="feature-art" src="/assets/kits/basketball-uniforms.svg" alt="Basketball uniform preview">
      </div>
    </section>
    <?php if (!empty($content['testimonials'])): ?>
      <section class="section alt">
        <div class="wrap">
          <h2>What teams say</h2>
          <div class="quote-grid">
            <?php foreach ($content['testimonials'] as $item): ?>
              <blockquote>
                <p><?= sg_h($item['quote'] ?? '') ?></p>
                <footer><?= sg_h($item['name'] ?? '') ?></footer>
              </blockquote>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>
    <?php
    sg_footer($content);
    return;
}

if ($slug === 'products') {
    $query = trim((string) ($_GET['q'] ?? ''));
    $products = sg_products($content);
    if ($query !== '') {
        $products = array_values(array_filter($products, function ($product) use ($query) {
            return stripos(($product['name'] ?? '') . ' ' . ($product['summary'] ?? ''), $query) !== false;
        }));
    }
    sg_header($content, 'Shop Custom Uniforms | Shak Gears', 'Browse custom soccer, basketball, cricket, and baseball uniforms, plus tracksuits, running shorts, hoodies, and polo shirts.', 'https://shakgears.com/products/');
    sg_breadcrumbs([['label' => 'Shop']]);
    ?>
    <section class="section">
      <div class="wrap shop-layout">
        <?php sg_shop_sidebar($content); ?>
        <div>
          <h1>Shop uniforms and team apparel</h1>
          <p>Custom teamwear for clubs, schools, and dealers in the United States and Canada. Pricing is confirmed on a quote.</p>
          <div class="sport-grid">
            <?php foreach ($products as $product) { sg_product_card($product); } ?>
          </div>
          <?php if (!$products): ?><p>No products matched that search.</p><?php endif; ?>
        </div>
      </div>
    </section>
    <?php
    sg_footer($content);
    return;
}

if (preg_match('#^products/([a-z0-9-]+)$#', $slug, $match)) {
    $product = sg_product($content, $match[1]);
    if (!$product) {
        http_response_code(404);
        $slug = 'missing';
    } else {
        $image = sg_asset_url($product['image'] ?? '', '/assets/kits/' . $product['slug'] . '.svg');
        sg_header($content, $product['title'] ?? ($product['name'] . ' | Shak Gears'), $product['summary'] ?? '', 'https://shakgears.com/products/' . $product['slug'] . '/');
        sg_breadcrumbs([
            ['label' => 'Shop', 'href' => '/products/'],
            ['label' => $product['name']],
        ]);
        ?>
        <section class="section">
          <div class="wrap shop-layout">
            <?php sg_shop_sidebar($content, $product['slug']); ?>
            <div>
              <div class="product-hero">
                <img src="<?= sg_h($image) ?>" alt="<?= sg_h($product['name']) ?>">
                <div>
                  <p class="eyebrow">Custom teamwear</p>
                  <h1><?= sg_h($product['name']) ?></h1>
                  <p><?= sg_h($product['summary'] ?? '') ?></p>
                  <a class="button" href="/quote/">Get team pricing</a>
                  <a class="button secondary" href="/design/?product=<?= sg_h(urlencode($product['slug'])) ?>">Preview a design</a>
                </div>
              </div>
              <?= sg_paragraphs((string) ($product['body'] ?? '')) ?>
              <?php if (!empty($product['children'])): ?>
                <h2>Shop this category</h2>
                <div class="chip-row">
                  <?php foreach ($product['children'] as $child): ?>
                    <a class="chip" href="/<?= sg_h(trim($child['slug'], '/')) ?>/"><?= sg_h($child['name']) ?></a>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <h2>Include in your request</h2>
              <ul>
                <li>Team or organization name</li>
                <li>Product and approximate quantity</li>
                <li>Colors, logo, names, and numbers</li>
                <li>Country and need-by timing, if you have one</li>
              </ul>
            </div>
          </div>
        </section>
        <?php
        sg_footer($content);
        return;
    }
}

if ($slug === 'design') {
    $selected = (string) ($_GET['product'] ?? 'soccer-uniforms');
    sg_header($content, 'Design Your Own Uniform | Shak Gears', 'Preview team colors, a team name, and a number, then send the look with a quote request.', 'https://shakgears.com/design/');
    sg_breadcrumbs([['label' => 'Design your uniform']]);
    ?>
    <section class="section">
      <div class="wrap design-layout">
        <div class="panel">
          <h1>Design your own uniform</h1>
          <p>This preview helps you describe the look. Final artwork, fabrics, and sizing are confirmed with the quote.</p>
          <label>Product
            <select id="design-product">
              <?php foreach (sg_products($content) as $product): ?>
                <option value="<?= sg_h($product['slug']) ?>"<?= $selected === $product['slug'] ? ' selected' : '' ?>><?= sg_h($product['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>Jersey color <input id="design-body" type="color" value="#10243f"></label>
          <label>Trim color <input id="design-trim" type="color" value="#e10613"></label>
          <label>Team name <input id="design-team" maxlength="16" value="SHAK"></label>
          <label>Number <input id="design-number" maxlength="3" value="10"></label>
          <a class="button" id="design-quote" href="/quote/">Send this look with a quote</a>
        </div>
        <div class="design-preview" id="design-preview" aria-live="polite">
          <svg class="preview-jersey" viewBox="0 0 280 320" role="img" aria-label="Uniform preview">
            <path id="preview-body" d="M40 70 L95 28 H185 L240 70 L214 118 L186 100 V270 H94 V100 L66 118 Z" fill="#10243f" stroke="#ffffff" stroke-width="4"/>
            <path id="preview-collar" d="M95 28 H185 L168 72 H112 Z" fill="#e10613"/>
            <text id="preview-team" x="140" y="145" text-anchor="middle" font-family="Arial" font-size="22" font-weight="700" fill="#ffffff">SHAK</text>
            <text id="preview-number" x="140" y="220" text-anchor="middle" font-family="Arial" font-size="64" font-weight="700" fill="#ffffff">10</text>
          </svg>
        </div>
      </div>
    </section>
    <script src="/js/design.js"></script>
    <?php
    sg_footer($content);
    return;
}

if ($slug === 'gallery') {
    $page = sg_page($content, 'gallery') ?? [];
    sg_header($content, $page['title'] ?? 'Uniform Gallery | Shak Gears', $page['description'] ?? '', 'https://shakgears.com/gallery/');
    sg_breadcrumbs([['label' => 'Uniform Gallery']]);
    ?>
    <section class="section">
      <div class="wrap">
        <h1><?= sg_h($page['heading'] ?? 'Uniform gallery') ?></h1>
        <?= sg_paragraphs((string) ($page['body'] ?? '')) ?>
        <div class="gallery-grid">
          <?php foreach ($content['gallery'] ?? [] as $item): ?>
            <figure>
              <img src="<?= sg_h(sg_asset_url($item['image'] ?? '', '/assets/logo.png')) ?>" alt="<?= sg_h($item['caption'] ?? '') ?>">
              <figcaption><?= sg_h($item['caption'] ?? '') ?></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    sg_footer($content);
    return;
}

if ($slug === 'faq') {
    $page = sg_page($content, 'faq') ?? [];
    sg_header($content, $page['title'] ?? 'FAQ | Shak Gears', $page['description'] ?? '', 'https://shakgears.com/faq/');
    sg_breadcrumbs([['label' => 'FAQ']]);
    $groups = [];
    foreach ($content['faqs'] ?? [] as $faq) {
        $groups[$faq['group'] ?? 'General'][] = $faq;
    }
    ?>
    <section class="section faq-section">
      <div class="wrap">
        <h1><?= sg_h($page['heading'] ?? 'Frequently asked questions') ?></h1>
        <div class="faq-grid">
          <?php foreach ($groups as $group => $items): ?>
            <section>
              <h2><?= sg_h($group) ?></h2>
              <?php foreach ($items as $item): ?>
                <details>
                  <summary><?= sg_h($item['question'] ?? '') ?></summary>
                  <p><?= sg_h($item['answer'] ?? '') ?></p>
                </details>
              <?php endforeach; ?>
            </section>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    sg_footer($content);
    return;
}

if ($slug === 'testimonials') {
    $page = sg_page($content, 'testimonials') ?? [];
    sg_header($content, $page['title'] ?? 'Testimonials | Shak Gears', $page['description'] ?? '', 'https://shakgears.com/testimonials/');
    sg_breadcrumbs([['label' => 'Testimonials']]);
    ?>
    <section class="section">
      <div class="wrap">
        <h1><?= sg_h($page['heading'] ?? 'Testimonials') ?></h1>
        <?php if (empty($content['testimonials'])): ?>
          <p>Team reviews will appear here when they are available.</p>
        <?php else: ?>
          <div class="quote-grid">
            <?php foreach ($content['testimonials'] as $item): ?>
              <blockquote>
                <p><?= sg_h($item['quote'] ?? '') ?></p>
                <footer><?= sg_h($item['name'] ?? '') ?></footer>
              </blockquote>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
    <?php
    sg_footer($content);
    return;
}

if ($slug === 'quote' || $slug === 'contact') {
    $page = sg_page($content, $slug) ?? [];
    sg_header($content, $page['title'] ?? 'Contact | Shak Gears', $page['description'] ?? '', 'https://shakgears.com/' . $slug . '/');
    sg_breadcrumbs([['label' => $page['heading'] ?? 'Contact']]);
    $prefill = '';
    foreach (sg_products($content) as $product) {
        if (($product['slug'] ?? '') === ($_GET['product'] ?? '')) {
            $prefill = $product['name'];
        }
    }
    ?>
    <section class="section">
      <div class="wrap split">
        <div>
          <h1><?= sg_h($page['heading'] ?? '') ?></h1>
          <?= sg_paragraphs((string) ($page['body'] ?? '')) ?>
          <div class="contact-cards">
            <?php if (!empty($site['phone'])): ?><article><h2>Phone</h2><p><?= sg_h($site['phone']) ?></p></article><?php endif; ?>
            <?php if (!empty($site['email'])): ?><article><h2>Email</h2><p><?= sg_h($site['email']) ?></p></article><?php endif; ?>
            <?php if (!empty($site['address'])): ?><article><h2>Address</h2><p><?= sg_h($site['address']) ?></p></article><?php endif; ?>
            <?php if (!empty($site['hours'])): ?><article><h2>Hours</h2><p><?= sg_h($site['hours']) ?></p></article><?php endif; ?>
            <?php if (empty($site['phone']) && empty($site['email']) && empty($site['address'])): ?>
              <article><h2>Quote requests</h2><p>Send the team, product, and artwork notes with the form. Pricing is confirmed after the request is reviewed.</p></article>
            <?php endif; ?>
          </div>
        </div>
        <div class="panel">
          <h2>Customize and quote</h2>
          <?php sg_quote_form($content, $prefill); ?>
        </div>
      </div>
    </section>
    <?php
    sg_footer($content);
    return;
}

if ($slug === 'sitemap') {
    sg_header($content, 'Sitemap | Shak Gears', 'Pages on the Shak Gears website.', 'https://shakgears.com/sitemap/');
    sg_breadcrumbs([['label' => 'Sitemap']]);
    echo '<section class="section"><div class="wrap"><h1>Sitemap</h1><ul class="sitemap-list">';
    echo '<li><a href="/">Home</a></li>';
    foreach (array_keys($content['pages'] ?? []) as $pageSlug) {
        echo '<li><a href="/' . sg_h($pageSlug) . '/">' . sg_h($pageSlug) . '</a></li>';
    }
    foreach (sg_products($content) as $product) {
        echo '<li><a href="/products/' . sg_h($product['slug']) . '/">' . sg_h($product['name']) . '</a></li>';
    }
    echo '</ul></div></section>';
    sg_footer($content);
    return;
}

if ($slug === 'resources') {
    $page = sg_page($content, 'resources') ?? [];
    sg_header($content, $page['title'] ?? 'Guides | Shak Gears', $page['description'] ?? '', 'https://shakgears.com/resources/');
    sg_breadcrumbs([['label' => 'Guides']]);
    echo '<section class="section"><div class="wrap"><h1>' . sg_h($page['heading'] ?? 'Guides') . '</h1>';
    echo sg_paragraphs((string) ($page['body'] ?? ''));
    echo '<div class="sport-grid">';
    foreach ($content['posts'] ?? [] as $post) {
        echo '<a class="product-card" href="/resources/' . sg_h($post['slug']) . '/"><h3>' . sg_h($post['title']) . '</h3><p>' . sg_h($post['summary']) . '</p></a>';
    }
    echo '</div></div></section>';
    sg_footer($content);
    return;
}

if (preg_match('#^resources/([a-z0-9-]+)$#', $slug, $match)) {
    foreach ($content['posts'] ?? [] as $post) {
        if (($post['slug'] ?? '') === $match[1]) {
            sg_header($content, $post['title'] . ' | Shak Gears', $post['summary'] ?? '', 'https://shakgears.com/resources/' . $post['slug'] . '/');
            sg_breadcrumbs([['label' => 'Guides', 'href' => '/resources/'], ['label' => $post['title']]]);
            echo '<section class="section"><div class="wrap prose"><h1>' . sg_h($post['title']) . '</h1>' . sg_paragraphs((string) ($post['body'] ?? '')) . '</div></section>';
            sg_footer($content);
            return;
        }
    }
}

if ($slug === 'size-charts' || str_starts_with($slug, 'size-charts/')) {
    $sport = $slug === 'size-charts' ? '' : substr($slug, strlen('size-charts/'));
    $page = sg_page($content, 'size-charts') ?? [];
    $title = $sport === '' ? ($page['title'] ?? 'Size Charts | Shak Gears') : (ucfirst($sport) . ' size chart | Shak Gears');
    sg_header($content, $title, $page['description'] ?? '', 'https://shakgears.com/' . $slug . '/');
    sg_breadcrumbs($sport === '' ? [['label' => 'Size charts']] : [['label' => 'Size charts', 'href' => '/size-charts/'], ['label' => ucfirst($sport)]]);
    echo '<section class="section"><div class="wrap"><h1>' . sg_h($sport === '' ? ($page['heading'] ?? 'Size charts') : ucfirst($sport) . ' sizing') . '</h1>';
    echo sg_paragraphs((string) ($page['body'] ?? ''));
    foreach ($content['size_charts'] ?? [] as $chart) {
        if ($sport !== '' && ($chart['slug'] ?? '') !== $sport) {
            continue;
        }
        echo '<details class="chart"' . ($sport !== '' ? ' open' : '') . '><summary>' . sg_h($chart['name']) . '</summary>';
        echo sg_paragraphs((string) ($chart['body'] ?? ''));
        $chartImage = sg_asset_url($chart['image'] ?? '');
        if ($chartImage !== '') {
            echo '<img src="' . sg_h($chartImage) . '" alt="' . sg_h($chart['name']) . ' size chart">';
        }
        echo '</details>';
    }
    echo '</div></section>';
    sg_footer($content);
    return;
}

foreach (sg_products($content) as $product) {
    foreach ($product['children'] ?? [] as $child) {
        if (trim((string) ($child['slug'] ?? ''), '/') !== $slug) {
            continue;
        }
        $page = sg_page($content, $slug) ?? [];
        $image = sg_asset_url($product['image'] ?? '', '/assets/kits/' . $product['slug'] . '.svg');
        sg_header($content, $page['title'] ?? ($child['name'] . ' | Shak Gears'), $page['description'] ?? '', 'https://shakgears.com/' . $slug . '/');
        sg_breadcrumbs([
            ['label' => 'Shop', 'href' => '/products/'],
            ['label' => $product['name'], 'href' => '/products/' . $product['slug'] . '/'],
            ['label' => $child['name']],
        ]);
        ?>
        <section class="section">
          <div class="wrap shop-layout">
            <?php sg_shop_sidebar($content, $product['slug']); ?>
            <div>
              <div class="product-hero">
                <img src="<?= sg_h($image) ?>" alt="<?= sg_h($child['name']) ?>">
                <div>
                  <p class="eyebrow">Custom uniforms</p>
                  <h1><?= sg_h($page['heading'] ?? $child['name']) ?></h1>
                  <?= sg_paragraphs((string) ($page['body'] ?? '')) ?>
                  <a class="button" href="/quote/">Get team pricing</a>
                </div>
              </div>
            </div>
          </div>
        </section>
        <?php
        sg_footer($content);
        return;
    }
}

$page = sg_page($content, $slug);
if ($page) {
    sg_header($content, $page['title'] ?? 'Shak Gears', $page['description'] ?? '', 'https://shakgears.com/' . $slug . '/');
    sg_breadcrumbs([['label' => $page['heading'] ?? $slug]]);
    $image = sg_asset_url($page['image'] ?? '');
    echo '<section class="section"><div class="wrap prose">';
    echo '<p class="eyebrow">' . sg_h($page['eyebrow'] ?? 'Shak Gears') . '</p>';
    echo '<h1>' . sg_h($page['heading'] ?? '') . '</h1>';
    if ($image !== '') {
        echo '<img class="page-image" src="' . sg_h($image) . '" alt="">';
    }
    echo sg_paragraphs((string) ($page['body'] ?? ''));
    echo '<p><a class="button" href="/quote/">Get team pricing</a></p>';
    echo '</div></section>';
    sg_footer($content);
    return;
}

http_response_code(404);
sg_header($content, 'Page not found | Shak Gears', 'The requested page could not be found.', 'https://shakgears.com/404');
echo '<section class="section"><div class="wrap"><h1>Page not found</h1><p><a href="/">Return home</a></p></div></section>';
sg_footer($content);
