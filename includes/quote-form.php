<?php
declare(strict_types=1);

function sg_quote_form(array $content, string $prefillProduct = ''): void
{
    $notice = $_SESSION['quote_notice'] ?? '';
    unset($_SESSION['quote_notice']);
    ?>
    <form class="quote-form" action="/quote/" method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
      <?php if ($notice !== ''): ?><p class="notice<?= str_starts_with($notice, 'Quote request saved') ? ' ok' : '' ?>"><?= sg_h($notice) ?></p><?php endif; ?>
      <label>Name <input name="name" required value="<?= sg_h($_GET['team'] ?? '') ?>"></label>
      <label>Organization <input name="organization" required></label>
      <label>Email <input name="email" type="email" required></label>
      <label>Country
        <select name="country" required>
          <option value="">Select</option>
          <option>United States</option>
          <option>Canada</option>
        </select>
      </label>
      <label>Product
        <select name="product" required>
          <option value="">Select</option>
          <?php foreach (sg_products($content) as $product): ?>
            <option<?= $prefillProduct === $product['name'] ? ' selected' : '' ?>><?= sg_h($product['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Quantity <input name="quantity" inputmode="numeric"></label>
      <label>Colors, names, or notes <textarea name="notes"><?= sg_h($_GET['notes'] ?? '') ?></textarea></label>
      <label>Artwork <input name="artwork" type="file" accept=".png,.jpg,.jpeg,.webp,.pdf"></label>
      <button class="button" type="submit">Submit quote request</button>
    </form>
    <?php
}

function sg_handle_quote(array $content): void
{
    sg_start_session();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product'])) {
        return;
    }
    if (!sg_csrf_ok()) {
        $_SESSION['quote_notice'] = 'The form expired. Please try again.';
        return;
    }
    $required = ['name', 'organization', 'email', 'country', 'product'];
    foreach ($required as $field) {
        if (trim((string) ($_POST[$field] ?? '')) === '') {
            $_SESSION['quote_notice'] = 'Please complete name, organization, email, country, and product.';
            return;
        }
    }
    $artwork = '';
    if (!empty($_FILES['artwork']['tmp_name']) && is_uploaded_file($_FILES['artwork']['tmp_name'])) {
        $artwork = sg_store_upload($_FILES['artwork'], 'uploads/inquiries');
    }
    $entry = [
        'received' => gmdate('c'),
        'name' => trim((string) $_POST['name']),
        'organization' => trim((string) $_POST['organization']),
        'email' => trim((string) $_POST['email']),
        'country' => trim((string) $_POST['country']),
        'product' => trim((string) $_POST['product']),
        'quantity' => trim((string) ($_POST['quantity'] ?? '')),
        'notes' => trim((string) ($_POST['notes'] ?? '')),
        'artwork' => $artwork,
    ];
    $file = sg_path('data/inquiries.json');
    $items = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    $items[] = $entry;
    file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n", LOCK_EX);
    $_SESSION['quote_notice'] = 'Quote request saved. Pricing is confirmed after the request is reviewed.';
}

function sg_store_upload(array $file, string $directory): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return '';
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        return '';
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'application/pdf' => 'pdf',
    ];
    if (!isset($map[$mime])) {
        return '';
    }
    $dir = sg_path($directory);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = bin2hex(random_bytes(8)) . '.' . $map[$mime];
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return '';
    }
    return $directory . '/' . $name;
}
