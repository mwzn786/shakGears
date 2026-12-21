<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/quote-form.php';
require_once __DIR__ . '/kit-art.php';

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
      <img class="spin-image" src="<?= sg_h($image) ?>" alt="<?= sg_h($product['name']) ?>">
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
        <img class="spin-image" src="<?= sg_h($hero) ?>" alt="<?= sg_h($home['hero_alt'] ?? 'Custom team uniforms') ?>">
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
        <img class="feature-art spin-image" src="/assets/kits/basketball-uniforms.svg" alt="Basketball uniform preview">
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
                <img class="spin-image" src="<?= sg_h($image) ?>" alt="<?= sg_h($product['name']) ?>">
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
    $selected = (string) ($_GET['product'] ?? '');
    if ($selected !== '' && sg_product($content, $selected) === null) {
        $selected = '';
    }
    $startStep = $selected === '' ? 'product' : 'design';
    $productKinds = [
        'soccer-uniforms' => 'soccer',
        'basketball-uniforms' => 'basketball',
        'cricket-uniforms' => 'cricket',
        'baseball-uniforms' => 'baseball',
        'tracksuits' => 'tracksuit',
        'running-shorts' => 'shorts',
        'hoodies' => 'hoodie',
        'polo-shirts' => 'polo',
    ];
    $productBottoms = [
        'cricket-uniforms' => 'pants',
        'baseball-uniforms' => 'pants',
        'tracksuits' => 'pants',
    ];
    sg_header($content, 'Design Your Own Uniform | Shak Gears', 'Choose a product, pick a design, then customize colours, text, and logos before requesting a quote.', 'https://shakgears.com/design/');
    sg_breadcrumbs([['label' => 'Design your uniform']]);
    ?>
    <?php
    $designs = [
        'classic' => 'Classic',
        'contrast' => 'Contrast',
        'hoops' => 'Hoops',
        'stripe' => 'Stripe',
        'panels' => 'Panels',
        'fade' => 'Fade',
    ];
    $palette = [
        '#10243f' => 'Navy',
        '#e10613' => 'Red',
        '#ffffff' => 'White',
        '#141414' => 'Black',
        '#1f6b3a' => 'Green',
        '#f0c14b' => 'Gold',
        '#1d4f91' => 'Royal',
        '#6b2d5b' => 'Maroon',
        '#f4f1ea' => 'Cream',
        '#8d99a6' => 'Grey',
        '#f28c28' => 'Orange',
        '#2f6f8f' => 'Teal',
    ];
    ?>
    <section class="designer" id="designer" data-step="<?= sg_h($startStep) ?>">
      <div class="designer-stage" id="design-preview" aria-live="polite">
        <p class="designer-empty" id="designer-empty">Select a product to start the design.</p>
        <div class="designer-tools" aria-label="View controls">
          <button type="button" data-zoom="in" aria-label="Zoom in">+</button>
          <button type="button" data-zoom="out" aria-label="Zoom out">−</button>
          <button type="button" data-rotate="-18" aria-label="Turn left">↺</button>
          <button type="button" data-rotate="18" aria-label="Turn right">↻</button>
          <button type="button" data-kit-view="front" aria-label="Reset view">⌂</button>
        </div>
        <div class="kit-stage" id="kit-stage" data-kind="soccer" data-bottom="shorts" data-design="classic" tabindex="0" aria-label="3D uniform preview. Drag to rotate.">
          <div class="kit-zoom" id="kit-zoom">
            <div class="kit-orbit" id="kit-orbit">
              <canvas class="kit-body-canvas" id="kit-body" aria-hidden="true"></canvas>
              <div class="garment garment-top">
                <div class="face front">
                  <?php sg_kit_top('front'); ?>
                  <img class="kit-logo" id="kit-logo" alt="" hidden>
                  <strong class="front-number" id="front-number">10</strong>
                </div>
                <div class="face back">
                  <?php sg_kit_top('back'); ?>
                  <span class="back-name" id="back-name">SHAK</span>
                  <strong class="back-number" id="back-number">10</strong>
                </div>
                <div class="face side"><?php sg_kit_side_top(); ?></div>
              </div>
              <div class="garment garment-bottom" id="garment-bottom">
                <div class="face front"><?php sg_kit_bottom('front'); ?></div>
                <div class="face back"><?php sg_kit_bottom('back'); ?></div>
                <div class="face side"><?php sg_kit_side_bottom(); ?></div>
              </div>
            </div>
          </div>
          <div class="kit-floor" aria-hidden="true"></div>
          <p class="spin-hint">Drag to turn the uniform</p>
        </div>
      </div>
      <aside class="designer-panel">
        <div class="designer-head">
          <h1>Design your own uniform</h1>
          <ol class="designer-steps">
            <li data-step-label="product">1. Product</li>
            <li data-step-label="design">2. Design</li>
            <li data-step-label="customize">3. Customize</li>
          </ol>
          <p id="designer-product-name"><?= $selected !== '' ? sg_h((string) (sg_product($content, $selected)['name'] ?? '')) : 'Choose a product to begin.' ?></p>
          <select id="design-product" hidden>
            <option value="">Select a product</option>
            <?php foreach (sg_products($content) as $product): ?>
              <option value="<?= sg_h($product['slug']) ?>"<?= $selected === $product['slug'] ? ' selected' : '' ?>><?= sg_h($product['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="designer-step" data-step="product"<?= $startStep === 'product' ? '' : ' hidden' ?>>
          <h2>Select a product</h2>
          <div class="product-choices">
            <?php foreach (sg_products($content) as $product): ?>
              <?php
                $kind = $productKinds[$product['slug']] ?? 'soccer';
                $bottom = $productBottoms[$product['slug']] ?? 'shorts';
              ?>
              <button type="button" class="product-choice<?= $selected === $product['slug'] ? ' active' : '' ?>" data-product="<?= sg_h($product['slug']) ?>">
                <span class="product-preview" data-kind="<?= sg_h($kind) ?>" data-bottom="<?= sg_h($bottom) ?>" data-design="classic" aria-hidden="true">
                  <?php if ($kind !== 'shorts') sg_kit_top('front'); ?>
                  <?php if (!in_array($kind, ['hoodie', 'polo'], true)) sg_kit_bottom('front'); ?>
                </span>
                <span><?= sg_h($product['name']) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
          <button class="button secondary" type="button" id="design-continue-draft" hidden>Continue saved draft</button>
        </div>
        <div class="designer-step" data-step="design"<?= $startStep === 'design' ? '' : ' hidden' ?>>
          <h2>Select a design</h2>
          <p>Choose a design for this product. You can change colours, text, and logos in the next step.</p>
          <div class="design-grid">
            <?php foreach ($designs as $id => $label): ?>
              <button type="button" class="design-choice<?= $id === 'classic' ? ' active' : '' ?>" data-design="<?= sg_h($id) ?>">
                <span class="design-thumb" data-thumb="<?= sg_h($id) ?>" aria-hidden="true"></span>
                <span><?= sg_h($label) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
          <div class="step-actions">
            <button class="button secondary" type="button" data-goto="product">Change product</button>
            <button class="button" type="button" id="design-continue">Customize this design</button>
          </div>
        </div>
        <div class="designer-step" data-step="customize" hidden>
        <div class="step-actions">
          <button class="button secondary" type="button" data-goto="product">Change product</button>
          <button class="button secondary" type="button" data-goto="design">Change design</button>
        </div>
        <div class="designer-tabs" role="tablist">
          <button type="button" class="active" data-tab="colours" role="tab" aria-selected="true">Colours</button>
          <button type="button" data-tab="text" role="tab" aria-selected="false">Text</button>
          <button type="button" data-tab="logos" role="tab" aria-selected="false">Logos</button>
        </div>
        <div class="designer-pane" data-pane="colours">
          <div class="colour-zones">
            <button type="button" class="colour-zone active" data-zone="body"><span class="zone-swatch" id="swatch-body"></span><span>Main colour</span></button>
            <button type="button" class="colour-zone" data-zone="trim"><span class="zone-swatch" id="swatch-trim"></span><span>Second colour</span></button>
            <button type="button" class="colour-zone" data-zone="collar"><span class="zone-swatch" id="swatch-collar"></span><span>Collar colour</span></button>
            <button type="button" class="colour-zone bottom-field" data-zone="bottom"><span class="zone-swatch" id="swatch-bottom"></span><span>Shorts or pants</span></button>
          </div>
          <div class="colour-palette" id="colour-palette">
            <?php foreach ($palette as $hex => $label): ?>
              <button type="button" data-palette="<?= sg_h($hex) ?>" style="background:<?= sg_h($hex) ?>" aria-label="<?= sg_h($label) ?>" title="<?= sg_h($label) ?>"></button>
            <?php endforeach; ?>
          </div>
          <input id="design-body" type="hidden" value="#10243f">
          <input id="design-trim" type="hidden" value="#e10613">
          <input id="design-collar" type="hidden" value="#e10613">
          <input id="design-bottom" type="hidden" value="#10243f">
        </div>
        <div class="designer-pane" data-pane="text" hidden>
          <label>Team or player name <input id="design-team" maxlength="16" value="SHAK"></label>
          <label>Number <input id="design-number" maxlength="3" value="10"></label>
          <label>Font
            <select id="design-font">
              <option value="Oswald, sans-serif">Oswald</option>
              <option value="Poppins, sans-serif">Poppins</option>
              <option value="Arial, sans-serif">Arial</option>
              <option value="Georgia, serif">Georgia</option>
            </select>
          </label>
          <label>Text colour
            <span class="colour-palette compact" data-text-palette>
              <?php foreach ($palette as $hex => $label): ?>
                <button type="button" data-text-color="<?= sg_h($hex) ?>" style="background:<?= sg_h($hex) ?>" aria-label="<?= sg_h($label) ?> text"></button>
              <?php endforeach; ?>
            </span>
          </label>
          <label>Number size
            <input id="design-size" type="range" min="36" max="78" value="58">
          </label>
          <label class="check-row"><input id="show-front-number" type="checkbox" checked> Front number</label>
          <label class="check-row"><input id="show-back-name" type="checkbox" checked> Back name</label>
          <label class="check-row"><input id="show-back-number" type="checkbox" checked> Back number</label>
          <input id="design-text" type="hidden" value="#ffffff">
        </div>
        <div class="designer-pane" data-pane="logos" hidden>
          <label>Upload a logo
            <input id="design-logo" type="file" accept="image/png,image/jpeg,image/webp">
          </label>
          <label>Logo size
            <input id="design-logo-size" type="range" min="24" max="44" value="32">
          </label>
          <button class="button secondary" type="button" id="design-logo-clear">Remove logo</button>
          <p>The logo is placed on the chest for this preview. Attach the same file on the quote form so it can be reviewed.</p>
        </div>
        </div>
        <div class="designer-actions">
          <button class="button secondary" type="button" id="design-undo">Undo</button>
          <button class="button secondary" type="button" id="design-save">Save draft</button>
          <button class="button secondary" type="button" id="design-reset">Reset</button>
          <a class="button designer-quote" id="design-quote" href="/quote/">Request a quote</a>
          <p class="designer-status" id="design-status" hidden></p>
        </div>
      </aside>
    </section>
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
              <img class="spin-image" src="<?= sg_h(sg_asset_url($item['image'] ?? '', '/assets/logo.png')) ?>" alt="<?= sg_h($item['caption'] ?? '') ?>">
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
                <img class="spin-image" src="<?= sg_h($image) ?>" alt="<?= sg_h($child['name']) ?>">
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
        echo '<img class="page-image spin-image" src="' . sg_h($image) . '" alt="">';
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
