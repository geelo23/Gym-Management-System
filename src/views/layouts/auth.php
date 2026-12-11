<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body class="auth-body">
    <div class="auth-visual">
        <a class="brand light" href="/"><span>G</span><b>GymFit</b></a>
        <div>
            <span class="eyebrow light">Train with purpose</span>
            <h1>Build your strongest self.</h1>
            <p>Structured workouts, clear progress, and a plan that adapts to your goals.</p>
        </div>
        <div class="auth-metrics"><span><b>7</b> day schedules</span><span><b>5+</b> workout splits</span><span><b>100%</b> tracked</span></div>
    </div>
    <main class="auth-panel">
        <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
        <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
        <?= $content ?>
    </main>
</body>
</html>
