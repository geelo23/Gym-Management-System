<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/views.php';
require __DIR__ . '/../src/app.php';
require __DIR__ . '/../src/admin.php';
require __DIR__ . '/../src/coach.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = request_method();

route($method, $path);
