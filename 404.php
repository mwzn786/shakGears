<?php
http_response_code(404);
$_SERVER['SCRIPT_NAME'] = '/missing/index.php';
require __DIR__ . '/includes/render.php';
