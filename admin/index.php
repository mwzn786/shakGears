<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require dirname(__DIR__) . '/includes/quote-form.php';
sg_require_admin();

$content = sg_content();
$view = (string) ($_GET['view'] ?? 'dashboard');
$message = '';

function admin_upload_field(string $field, string $current): string
{
    if (empty($_FILES[$field]['tmp_name'])) {
        return $current;
    }
    $stored = sg_store_upload($_FILES[$field], 'uploads');
    if ($stored !== '' && !preg_match('/\.(jpg|png|webp|gif)$/', $stored)) {
        return $current;
    }
    return $stored !== '' ? $stored : $current;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!sg_csrf_ok()) {
        $message = 'The form expired. Try again.';
    } else {
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'site') {
            foreach (['phone', 'email', 'address', 'hours', 'footer_blurb'] as $field) {
                $content['site'][$field] = trim((string) ($_POST[$field] ?? ''));
            }
            $content['site']['logo'] = admin_upload_field('logo', $content['site']['logo'] ?? 'assets/logo.png');
            $content['home']['heading'] = trim((string) ($_POST['heading'] ?? ''));
            $content['home']['lede'] = trim((string) ($_POST['lede'] ?? ''));
            $content['home']['hero_image'] = admin_upload_field('hero_image', $content['home']['hero_image'] ?? 'assets/hero.svg');
            sg_save_content($content);
            $message = 'Site settings saved.';
            $view = 'site';
        }
        if ($action === 'page') {
            $slug = (string) ($_POST['slug'] ?? '');
            if (isset($content['pages'][$slug])) {
                foreach (['title', 'description', 'heading', 'body'] as $field) {
                    $content['pages'][$slug][$field] = trim((string) ($_POST[$field] ?? ''));
                }
                $content['pages'][$slug]['image'] = admin_upload_field('image', $content['pages'][$slug]['image'] ?? '');
                sg_save_content($content);
                $message = 'Page saved.';
            }
            $view = 'page';
            $_GET['slug'] = $slug;
        }
        if ($action === 'product') {
            $slug = (string) ($_POST['slug'] ?? '');
            foreach ($content['products'] as &$product) {
                if (($product['slug'] ?? '') === $slug) {
                    foreach (['name', 'title', 'summary', 'body'] as $field) {
                        $product[$field] = trim((string) ($_POST[$field] ?? ''));
                    }
                    $product['image'] = admin_upload_field('image', $product['image'] ?? '');
                }
            }
            unset($product);
            sg_save_content($content);
            $message = 'Product saved.';
            $view = 'product';
            $_GET['slug'] = $slug;
        }
        if ($action === 'gallery_add') {
            $image = admin_upload_field('image', '');
            if ($image !== '') {
                $content['gallery'][] = [
                    'image' => $image,
                    'caption' => trim((string) ($_POST['caption'] ?? '')),
                ];
                sg_save_content($content);
                $message = 'Gallery image added.';
            } else {
                $message = 'Choose a JPG, PNG, or WebP image.';
            }
            $view = 'gallery';
        }
        if ($action === 'gallery_delete') {
            $index = (int) ($_POST['index'] ?? -1);
            if (isset($content['gallery'][$index])) {
                array_splice($content['gallery'], $index, 1);
                sg_save_content($content);
                $message = 'Gallery image removed.';
            }
            $view = 'gallery';
        }
        if ($action === 'faq') {
            $content['faqs'][] = [
                'group' => trim((string) ($_POST['group'] ?? 'General')),
                'question' => trim((string) ($_POST['question'] ?? '')),
                'answer' => trim((string) ($_POST['answer'] ?? '')),
            ];
            sg_save_content($content);
            $message = 'Question added.';
            $view = 'faqs';
        }
        if ($action === 'testimonial') {
            $content['testimonials'][] = [
                'name' => trim((string) ($_POST['name'] ?? '')),
                'quote' => trim((string) ($_POST['quote'] ?? '')),
            ];
            sg_save_content($content);
            $message = 'Testimonial added.';
            $view = 'testimonials';
        }
        if ($action === 'chart') {
            $slug = (string) ($_POST['slug'] ?? '');
            foreach ($content['size_charts'] as &$chart) {
                if (($chart['slug'] ?? '') === $slug) {
                    $chart['body'] = trim((string) ($_POST['body'] ?? ''));
                    $chart['image'] = admin_upload_field('image', $chart['image'] ?? '');
                }
            }
            unset($chart);
            sg_save_content($content);
            $message = 'Size chart saved.';
            $view = 'charts';
        }
        if ($action === 'password') {
            $password = (string) ($_POST['password'] ?? '');
            if (strlen($password) < 10) {
                $message = 'Use a password with at least 10 characters.';
            } else {
                file_put_contents(sg_admin_file(), json_encode(['hash' => password_hash($password, PASSWORD_DEFAULT)], JSON_PRETTY_PRINT));
                $message = 'Password updated.';
            }
            $view = 'password';
        }
    }
}

$inquiries = is_file(sg_path('data/inquiries.json')) ? (json_decode((string) file_get_contents(sg_path('data/inquiries.json')), true) ?: []) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Shak Gears</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css">
</head>
<body class="admin-body">
  <main class="admin-shell">
    <h1>Shak Gears admin</h1>
    <nav class="admin-nav">
      <a href="/admin/">Dashboard</a>
      <a href="/admin/?view=site">Site and homepage</a>
      <a href="/admin/?view=pages">Pages</a>
      <a href="/admin/?view=products">Products</a>
      <a href="/admin/?view=gallery">Gallery</a>
      <a href="/admin/?view=faqs">FAQ</a>
      <a href="/admin/?view=testimonials">Testimonials</a>
      <a href="/admin/?view=charts">Size charts</a>
      <a href="/admin/?view=inquiries">Quote requests</a>
      <a href="/admin/?view=password">Password</a>
      <a href="/" >View site</a>
      <a href="/admin/logout.php">Log out</a>
    </nav>
    <?php if ($message !== ''): ?><p class="notice<?= str_contains($message, 'saved') || str_contains($message, 'added') || str_contains($message, 'removed') || str_contains($message, 'updated') ? ' ok' : '' ?>"><?= sg_h($message) ?></p><?php endif; ?>

    <?php if ($view === 'dashboard'): ?>
      <section class="admin-card">
        <h2>Update the website</h2>
        <p>Change text, replace images, add gallery photos, and review quote requests. Contact details stay blank on the public site until you save them here.</p>
        <p><?= count($inquiries) ?> quote request<?= count($inquiries) === 1 ? '' : 's' ?> saved.</p>
      </section>
    <?php endif; ?>

    <?php if ($view === 'site'): ?>
      <form class="admin-card admin-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
        <input type="hidden" name="action" value="site">
        <h2>Site and homepage</h2>
        <label>Phone <input name="phone" value="<?= sg_h($content['site']['phone'] ?? '') ?>"></label>
        <label>Email <input name="email" type="email" value="<?= sg_h($content['site']['email'] ?? '') ?>"></label>
        <label>Address <input name="address" value="<?= sg_h($content['site']['address'] ?? '') ?>"></label>
        <label>Hours <input name="hours" value="<?= sg_h($content['site']['hours'] ?? '') ?>"></label>
        <label>Footer text <textarea name="footer_blurb"><?= sg_h($content['site']['footer_blurb'] ?? '') ?></textarea></label>
        <label>Logo <input name="logo" type="file" accept="image/*"></label>
        <label>Homepage heading <input name="heading" value="<?= sg_h($content['home']['heading'] ?? '') ?>"></label>
        <label>Homepage intro <textarea name="lede"><?= sg_h($content['home']['lede'] ?? '') ?></textarea></label>
        <label>Homepage image <input name="hero_image" type="file" accept="image/*"></label>
        <?php if (!empty($content['home']['hero_image'])): ?><img class="thumb" src="/<?= sg_h($content['home']['hero_image']) ?>" alt=""><?php endif; ?>
        <button class="button" type="submit">Save</button>
      </form>
    <?php endif; ?>

    <?php if ($view === 'pages'): ?>
      <section class="admin-card">
        <h2>Pages</h2>
        <ul>
          <?php foreach ($content['pages'] as $slug => $page): ?>
            <li><a href="/admin/?view=page&amp;slug=<?= sg_h(urlencode($slug)) ?>"><?= sg_h($page['heading'] ?? $slug) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <?php if ($view === 'page'):
      $slug = (string) ($_GET['slug'] ?? '');
      $page = $content['pages'][$slug] ?? null;
    ?>
      <?php if ($page): ?>
        <form class="admin-card admin-form" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
          <input type="hidden" name="action" value="page">
          <input type="hidden" name="slug" value="<?= sg_h($slug) ?>">
          <h2><?= sg_h($page['heading'] ?? $slug) ?></h2>
          <label>Browser title <input name="title" value="<?= sg_h($page['title'] ?? '') ?>"></label>
          <label>Search description <textarea name="description"><?= sg_h($page['description'] ?? '') ?></textarea></label>
          <label>Heading <input name="heading" value="<?= sg_h($page['heading'] ?? '') ?>"></label>
          <label>Body <textarea name="body"><?= sg_h($page['body'] ?? '') ?></textarea></label>
          <label>Image <input name="image" type="file" accept="image/*"></label>
          <button class="button" type="submit">Save page</button>
        </form>
      <?php endif; ?>
    <?php endif; ?>

    <?php if ($view === 'products'): ?>
      <section class="admin-card">
        <h2>Products</h2>
        <ul>
          <?php foreach ($content['products'] as $product): ?>
            <li><a href="/admin/?view=product&amp;slug=<?= sg_h(urlencode($product['slug'])) ?>"><?= sg_h($product['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <?php if ($view === 'product'):
      $slug = (string) ($_GET['slug'] ?? '');
      $product = sg_product($content, $slug);
    ?>
      <?php if ($product): ?>
        <form class="admin-card admin-form" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
          <input type="hidden" name="action" value="product">
          <input type="hidden" name="slug" value="<?= sg_h($slug) ?>">
          <h2><?= sg_h($product['name']) ?></h2>
          <label>Name <input name="name" value="<?= sg_h($product['name'] ?? '') ?>"></label>
          <label>Browser title <input name="title" value="<?= sg_h($product['title'] ?? '') ?>"></label>
          <label>Summary <textarea name="summary"><?= sg_h($product['summary'] ?? '') ?></textarea></label>
          <label>Body <textarea name="body"><?= sg_h($product['body'] ?? '') ?></textarea></label>
          <label>Image <input name="image" type="file" accept="image/*"></label>
          <?php if (!empty($product['image'])): ?><img class="thumb" src="/<?= sg_h($product['image']) ?>" alt=""><?php endif; ?>
          <button class="button" type="submit">Save product</button>
        </form>
      <?php endif; ?>
    <?php endif; ?>

    <?php if ($view === 'gallery'): ?>
      <form class="admin-card admin-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
        <input type="hidden" name="action" value="gallery_add">
        <h2>Add a gallery image</h2>
        <label>Image <input name="image" type="file" accept="image/*" required></label>
        <label>Caption <input name="caption"></label>
        <button class="button" type="submit">Add image</button>
      </form>
      <?php foreach ($content['gallery'] as $index => $item): ?>
        <form class="admin-card" method="post">
          <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
          <input type="hidden" name="action" value="gallery_delete">
          <input type="hidden" name="index" value="<?= (int) $index ?>">
          <img class="thumb" src="/<?= sg_h($item['image']) ?>" alt="">
          <p><?= sg_h($item['caption'] ?? '') ?></p>
          <button class="button" type="submit">Remove</button>
        </form>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($view === 'faqs'): ?>
      <form class="admin-card admin-form" method="post">
        <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
        <input type="hidden" name="action" value="faq">
        <h2>Add a question</h2>
        <label>Group <input name="group" value="Ordering"></label>
        <label>Question <input name="question" required></label>
        <label>Answer <textarea name="answer" required></textarea></label>
        <button class="button" type="submit">Add question</button>
      </form>
    <?php endif; ?>

    <?php if ($view === 'testimonials'): ?>
      <form class="admin-card admin-form" method="post">
        <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
        <input type="hidden" name="action" value="testimonial">
        <h2>Add a testimonial</h2>
        <label>Name <input name="name" required></label>
        <label>Quote <textarea name="quote" required></textarea></label>
        <button class="button" type="submit">Add testimonial</button>
      </form>
    <?php endif; ?>

    <?php if ($view === 'charts'): ?>
      <?php foreach ($content['size_charts'] as $chart): ?>
        <form class="admin-card admin-form" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
          <input type="hidden" name="action" value="chart">
          <input type="hidden" name="slug" value="<?= sg_h($chart['slug']) ?>">
          <h2><?= sg_h($chart['name']) ?></h2>
          <label>Notes <textarea name="body"><?= sg_h($chart['body'] ?? '') ?></textarea></label>
          <label>Chart image <input name="image" type="file" accept="image/*"></label>
          <button class="button" type="submit">Save chart</button>
        </form>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($view === 'inquiries'): ?>
      <section class="admin-card">
        <h2>Quote requests</h2>
        <?php if (!$inquiries): ?><p>No requests yet.</p><?php endif; ?>
        <?php foreach (array_reverse($inquiries) as $item): ?>
          <article>
            <h3><?= sg_h($item['organization'] ?? '') ?></h3>
            <p><?= sg_h(($item['name'] ?? '') . ' · ' . ($item['email'] ?? '') . ' · ' . ($item['product'] ?? '')) ?></p>
            <p><?= sg_h($item['notes'] ?? '') ?></p>
            <?php if (!empty($item['artwork'])): ?><p><a href="/<?= sg_h($item['artwork']) ?>">Artwork</a></p><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>

    <?php if ($view === 'password'): ?>
      <form class="admin-card admin-form" method="post">
        <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
        <input type="hidden" name="action" value="password">
        <h2>Change password</h2>
        <label>New password <input name="password" type="password" required></label>
        <button class="button" type="submit">Update password</button>
      </form>
    <?php endif; ?>
  </main>
</body>
</html>
