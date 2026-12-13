<?php

declare(strict_types=1);

session_start();

const APP_NAME = 'GymFit';
const BASE_PATH = __DIR__ . '/..';
const DB_PATH = BASE_PATH . '/storage/gymfit.sqlite';

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!is_dir(BASE_PATH . '/storage')) {
        mkdir(BASE_PATH . '/storage', 0775, true);
    }

    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    if ((int) $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'users'")->fetchColumn() === 0) {
        $pdo->exec((string) file_get_contents(BASE_PATH . '/src/schema.sql'));
        require BASE_PATH . '/src/seed.php';
    } else {
        $version = (int) $pdo->query("SELECT COALESCE((SELECT CAST(value AS INTEGER) FROM settings WHERE key = 'workout_catalog_version'), 0)")->fetchColumn();
        if ($version < 2) {
            require BASE_PATH . '/src/seed.php';
        }
    }

    return $pdo;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_token'] ?? '')) {
        http_response_code(419);
        exit('Invalid or expired form token.');
    }
}

function flash(string $key, ?string $value = null): ?string
{
    if ($value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}

function user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_user(): array
{
    if (!user()) {
        redirect('/login');
    }
    return user();
}

function require_admin(): array
{
    $account = require_user();
    if (($account['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
    return $account;
}

function is_active(string $path): string
{
    return ($_SERVER['PATH_INFO'] ?? '/') === $path ? 'active' : '';
}

function url(string $path): string
{
    return $path;
}

function paginate(string $sql, array $params = [], int $perPage = 10): array
{
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $offset = ($page - 1) * $perPage;
    $countSql = 'SELECT COUNT(*) FROM (' . $sql . ')';
    $countStmt = db()->prepare($countSql);
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();
    $stmt = db()->prepare($sql . ' LIMIT ? OFFSET ?');
    foreach ($params as $key => $value) {
        $stmt->bindValue(is_int($key) ? $key + 1 : $key, $value);
    }
    $stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
    $stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    return [$stmt->fetchAll(), $page, max(1, (int) ceil($total / $perPage))];
}

function validate_required(array $fields): ?string
{
    foreach ($fields as $field => $label) {
        if (trim((string) ($_POST[$field] ?? '')) === '') {
            return $label . ' is required.';
        }
    }
    return null;
}

function day_label(string $day): string
{
    return match ($day) {
        'Mon' => 'Monday',
        'Tue' => 'Tuesday',
        'Wed' => 'Wednesday',
        'Thu' => 'Thursday',
        'Fri' => 'Friday',
        'Sat' => 'Saturday',
        'Sun' => 'Sunday',
        default => $day,
    };
}

function today_day(): string
{
    return date('D');
}

