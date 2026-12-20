<?php
declare(strict_types=1);

const SG_ROOT = __DIR__ . '/..';

function sg_path(string $relative): string
{
    return SG_ROOT . '/' . ltrim($relative, '/');
}

function sg_h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sg_default_file(): string
{
    return sg_path('data/content.default.json');
}

function sg_content_file(): string
{
    return sg_path('data/content.json');
}

function sg_ensure_content(): void
{
    $live = sg_content_file();
    if (!is_file($live)) {
        if (!is_dir(sg_path('data'))) {
            mkdir(sg_path('data'), 0755, true);
        }
        copy(sg_default_file(), $live);
    }
    if (!is_file(sg_path('data/setup-key.txt'))) {
        file_put_contents(sg_path('data/setup-key.txt'), bin2hex(random_bytes(16)));
    }
}

function sg_content(): array
{
    sg_ensure_content();
    $json = file_get_contents(sg_content_file());
    $data = json_decode((string) $json, true);
    if (!is_array($data)) {
        $data = json_decode((string) file_get_contents(sg_default_file()), true) ?: [];
    }
    return $data;
}

function sg_save_content(array $data): void
{
    $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($encoded === false) {
        throw new RuntimeException('Could not encode content.');
    }
    $tmp = sg_content_file() . '.tmp';
    file_put_contents($tmp, $encoded . "\n", LOCK_EX);
    rename($tmp, sg_content_file());
    sg_write_sitemap($data);
}

function sg_site(array $content): array
{
    return $content['site'] ?? [];
}

function sg_safe_asset(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '' || str_contains($path, '..') || str_starts_with($path, '/')) {
        return '';
    }
    if (!preg_match('#^(assets|uploads)/[A-Za-z0-9._/-]+$#', $path)) {
        return '';
    }
    return $path;
}

function sg_asset_url(?string $path, string $fallback = ''): string
{
    $safe = sg_safe_asset($path);
    if ($safe !== '' && is_file(sg_path($safe))) {
        return '/' . $safe;
    }
    return $fallback;
}

function sg_paragraphs(string $text): string
{
    $blocks = preg_split("/\n\s*\n/", trim($text)) ?: [];
    $html = '';
    foreach ($blocks as $block) {
        $lines = preg_split("/\n/", trim($block)) ?: [];
        $isList = $lines !== [] && str_starts_with(trim($lines[0]), '- ');
        if ($isList) {
            $html .= '<ul>';
            foreach ($lines as $line) {
                $html .= '<li>' . sg_h(preg_replace('/^- /', '', trim($line))) . '</li>';
            }
            $html .= '</ul>';
            continue;
        }
        $html .= '<p>' . nl2br(sg_h(trim($block))) . '</p>';
    }
    return $html;
}

function sg_products(array $content): array
{
    return $content['products'] ?? [];
}

function sg_product(array $content, string $slug): ?array
{
    foreach (sg_products($content) as $product) {
        if (($product['slug'] ?? '') === $slug) {
            return $product;
        }
    }
    return null;
}

function sg_page(array $content, string $slug): ?array
{
    return $content['pages'][$slug] ?? null;
}

function sg_write_sitemap(array $content): void
{
    $urls = ['https://shakgears.com/', 'https://shakgears.com/products/', 'https://shakgears.com/design/'];
    foreach (array_keys($content['pages'] ?? []) as $slug) {
        $urls[] = 'https://shakgears.com/' . trim($slug, '/') . '/';
    }
    foreach (sg_products($content) as $product) {
        $urls[] = 'https://shakgears.com/products/' . $product['slug'] . '/';
        foreach ($product['children'] ?? [] as $child) {
            $urls[] = 'https://shakgears.com/' . trim($child['slug'], '/') . '/';
        }
    }
    $urls = array_values(array_unique($urls));
    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach ($urls as $url) {
        $xml .= '  <url><loc>' . sg_h($url) . "</loc></url>\n";
    }
    $xml .= "</urlset>\n";
    file_put_contents(sg_path('sitemap.xml'), $xml);
}

function sg_start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function sg_csrf_token(): string
{
    sg_start_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function sg_csrf_ok(): bool
{
    sg_start_session();
    $token = $_POST['csrf'] ?? '';
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

function sg_admin_file(): string
{
    return sg_path('data/admin.json');
}

function sg_admin_ready(): bool
{
    return is_file(sg_admin_file());
}

function sg_require_admin(): void
{
    sg_start_session();
    if (empty($_SESSION['admin'])) {
        header('Location: /admin/login.php');
        exit;
    }
}
