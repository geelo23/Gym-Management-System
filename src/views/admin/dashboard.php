<div class="page-heading"><div><span class="eyebrow">Control center</span><h1>Admin dashboard</h1><p>Monitor the platform and manage its training content.</p></div><a class="button" href="/admin/splits">Create workout split</a></div>
<div class="stats-grid admin-stats">
    <?= stat_card('Total users', $metrics['users'], '◉', 'blue') ?>
    <?= stat_card('Active users', $metrics['active_users'], '✓', 'green') ?>
    <?= stat_card('Workout splits', $metrics['splits'], '◆', 'purple') ?>
    <?= stat_card('Exercises', $metrics['exercises'], '⌁', 'orange') ?>
    <?= stat_card('Completed sessions', $metrics['completed'], '◷', 'green') ?>
    <?= stat_card('New feedback', $metrics['feedback'], '✉', 'blue') ?>
</div>
<div class="dashboard-grid">
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Engagement</span><h2>Popular programs</h2></div></div><div class="ranking"><?php foreach ($popular as $item): ?><div><span><?= e($item['name']) ?></span><b><?= (int) $item['members'] ?> members</b></div><?php endforeach; ?></div></section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Inbox</span><h2>Recent feedback</h2></div><a href="/admin/feedback">View all</a></div><?php foreach ($recent as $item): ?><article class="feedback-item"><div><strong><?= e($item['name']) ?></strong><span class="badge"><?= e($item['status']) ?></span></div><p><?= e($item['message']) ?></p></article><?php endforeach; ?><?php if (!$recent): ?><p class="muted">No feedback has been submitted.</p><?php endif; ?></section>
</div>
