<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Admin') ?> | GymFit Admin</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
    <div class="app-shell admin-shell">
        <aside class="sidebar">
            <a class="brand" href="/admin"><span>G</span><b>GymFit</b><small>Admin</small></a>
            <nav>
                <a class="<?= is_active('/admin') ?>" href="/admin"><span>▦</span>Dashboard</a>
                <a class="<?= is_active('/admin/users') ?>" href="/admin/users"><span>◉</span>Users</a>
                <a class="<?= is_active('/admin/splits') ?>" href="/admin/splits"><span>◆</span>Workout splits</a>
                <a class="<?= is_active('/admin/exercises') ?>" href="/admin/exercises"><span>⌁</span>Exercises</a>
                <a class="<?= is_active('/admin/library') ?>" href="/admin/library"><span>◫</span>Muscle & equipment</a>
                <a class="<?= is_active('/admin/reports') ?>" href="/admin/reports"><span>◷</span>Reports</a>
                <a class="<?= is_active('/admin/feedback') ?>" href="/admin/feedback"><span>✉</span>Feedback</a>
                <a class="<?= is_active('/admin/settings') ?>" href="/admin/settings"><span>⚙</span>Settings</a>
                <p class="nav-label">Member area</p>
                <a href="/dashboard"><span>←</span>Back to app</a>
            </nav>
            <form action="/logout" method="post" class="logout-form"><?= form_token() ?><button type="submit">↪ Sign out</button></form>
        </aside>
        <main>
            <header class="topbar"><button class="menu-button" type="button">☰</button><div><span class="eyebrow">Administration</span><strong><?= e(user()['name']) ?></strong></div><div class="avatar"><?= e(strtoupper(substr(user()['name'], 0, 1))) ?></div></header>
            <section class="page">
                <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
                <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
                <?= $content ?>
            </section>
        </main>
    </div>
    <script src="/assets/app.js"></script>
</body>
</html>
