<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
sg_ensure_content();
sg_start_session();

$error = '';
if (sg_admin_ready() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!sg_csrf_ok()) {
        $error = 'The form expired. Try again.';
    } else {
        $admin = json_decode((string) file_get_contents(sg_admin_file()), true) ?: [];
        $password = (string) ($_POST['password'] ?? '');
        if (!empty($admin['hash']) && password_verify($password, $admin['hash'])) {
            $_SESSION['admin'] = true;
            header('Location: /admin/');
            exit;
        }
        $error = 'That password did not match.';
    }
}

if (!sg_admin_ready() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $key = trim((string) file_get_contents(sg_path('data/setup-key.txt')));
    $password = (string) ($_POST['password'] ?? '');
    if (!sg_csrf_ok()) {
        $error = 'The form expired. Try again.';
    } elseif (!hash_equals($key, trim((string) ($_POST['setup_key'] ?? '')))) {
        $error = 'The setup key did not match.';
    } elseif (strlen($password) < 10) {
        $error = 'Use a password with at least 10 characters.';
    } else {
        file_put_contents(sg_admin_file(), json_encode(['hash' => password_hash($password, PASSWORD_DEFAULT)], JSON_PRETTY_PRINT));
        $_SESSION['admin'] = true;
        header('Location: /admin/');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin login | Shak Gears</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css">
</head>
<body class="admin-body">
  <main class="admin-shell">
    <section class="admin-card">
      <h1><?= sg_admin_ready() ? 'Admin login' : 'Create the admin password' ?></h1>
      <?php if (!sg_admin_ready()): ?>
        <p>Open <code>data/setup-key.txt</code> in the hosting file manager and paste that setup key here. The key is not shown on the public site.</p>
      <?php endif; ?>
      <?php if ($error !== ''): ?><p class="notice"><?= sg_h($error) ?></p><?php endif; ?>
      <form class="admin-form" method="post">
        <input type="hidden" name="csrf" value="<?= sg_h(sg_csrf_token()) ?>">
        <?php if (!sg_admin_ready()): ?>
          <label>Setup key <input name="setup_key" required></label>
        <?php endif; ?>
        <label>Password <input name="password" type="password" required></label>
        <button class="button" type="submit"><?= sg_admin_ready() ? 'Log in' : 'Save password' ?></button>
      </form>
    </section>
  </main>
</body>
</html>
