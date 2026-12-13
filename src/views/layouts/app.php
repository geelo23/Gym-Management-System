<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="/dashboard"><span>G</span><b>GymFit</b></a>
            <nav>
                <a class="<?= is_active('/dashboard') ?>" href="/dashboard"><span>⌂</span>Dashboard</a>
                <a class="<?= is_active('/splits') ?>" href="/splits"><span>◆</span>Workout Splits</a>
                <a class="<?= is_active('/coach') ?>" href="/coach"><span>✦</span>AI Fitness Coach</a>
                <a class="<?= is_active('/tracker') ?>" href="/tracker"><span>✓</span>Tracker</a>
                <a class="<?= is_active('/history') ?>" href="/history"><span>◷</span>History</a>
                <a class="<?= is_active('/profile') ?>" href="/profile"><span>◉</span>Profile</a>
                <a class="<?= is_active('/feedback') ?>" href="/feedback"><span>✉</span>Feedback</a>
                <?php if ((user()['role'] ?? '') === 'admin'): ?>
                    <p class="nav-label">Administration</p>
                    <a class="<?= str_starts_with($_SERVER['PATH_INFO'] ?? '', '/admin') ? 'active' : '' ?>" href="/admin"><span>▦</span>Admin Dashboard</a>
                <?php endif; ?>
            </nav>
            <form action="/logout" method="post" class="logout-form"><?= form_token() ?><button type="submit">↪ Sign out</button></form>
        </aside>
        <main>
            <header class="topbar">
                <button class="menu-button" type="button" aria-label="Toggle navigation">☰</button>
                <div>
                    <span class="eyebrow">Welcome back</span>
                    <strong><?= e(user()['name'] ?? 'Member') ?></strong>
                </div>
                <div class="avatar"><?= e(strtoupper(substr(user()['name'] ?? 'M', 0, 1))) ?></div>
            </header>
            <section class="page">
                <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
                <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
                <?= $content ?>
            </section>
        </main>
    </div>
    <script src="/assets/app.js"></script>
    <?php if (($_SERVER['PATH_INFO'] ?? '/') === '/coach'): ?><script src="/assets/coach.js"></script><?php endif; ?>
</body>
</html>

