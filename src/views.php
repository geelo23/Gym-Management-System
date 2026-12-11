<?php

declare(strict_types=1);

function render(string $view, array $data = [], string $layout = 'app'): void
{
    extract($data);
    ob_start();
    require BASE_PATH . '/src/views/' . $view . '.php';
    $content = (string) ob_get_clean();
    require BASE_PATH . '/src/views/layouts/' . $layout . '.php';
}

function form_token(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function stat_card(string $label, mixed $value, string $icon, string $tone = 'green'): string
{
    return '<article class="stat-card"><div class="stat-icon ' . e($tone) . '">' . e($icon) . '</div><div><span>' . e($label) . '</span><strong>' . e($value) . '</strong></div></article>';
}

function status_badge(string $status): string
{
    $class = strtolower(preg_replace('/[^a-z]/i', '-', $status));
    return '<span class="badge ' . e($class) . '">' . e($status) . '</span>';
}

