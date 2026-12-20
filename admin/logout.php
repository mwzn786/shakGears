<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
sg_start_session();
$_SESSION = [];
session_destroy();
header('Location: /admin/login.php');
exit;
