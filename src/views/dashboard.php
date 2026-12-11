<div class="page-heading">
    <div><span class="eyebrow">Overview</span><h1>Dashboard</h1><p>Your training overview at a glance.</p></div>
    <a class="button" href="/splits">Browse splits</a>
</div>
<div class="stats-grid">
    <?= stat_card('Current split', $selected['name'] ?? 'Not selected', '◆', 'green') ?>
    <?= stat_card('This week', $weekCompleted . ' workouts', '✓', 'blue') ?>
    <?= stat_card('Completed total', $totalCompleted, '◷', 'purple') ?>
    <?= stat_card('Next session', $today['title'] ?? 'Recovery', '↗', 'orange') ?>
</div>
<div class="dashboard-grid">
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">Today's plan</span><h2><?= e($today['title'] ?? 'Recovery day') ?></h2></div><span class="badge"><?= e($today['day_type'] ?? 'Rest') ?></span></div>
        <?php if (!empty($today['id'])): ?>
            <p class="muted"><?= e($today['muscle_group']) ?> · <?= e($today['instructions']) ?></p>
            <div class="exercise-preview">
                <?php foreach ($todayExercises as $exercise): ?>
                    <a href="/exercise/<?= (int) $exercise['id'] ?>"><span><?= e($exercise['name']) ?></span><small><?= (int) $exercise['sets'] ?> × <?= e($exercise['reps']) ?></small></a>
                <?php endforeach; ?>
            </div>
            <a class="button secondary" href="/tracker?day=<?= (int) $today['id'] ?>">Open workout tracker</a>
        <?php else: ?>
            <div class="empty-state"><span>☀</span><h3>Recovery is progress</h3><p>Take time to restore and prepare for your next session.</p></div>
        <?php endif; ?>
    </section>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">Weekly rhythm</span><h2>Your week</h2></div></div>
        <div class="week-list">
            <?php foreach ($week as $day): ?>
                <a href="/tracker?day=<?= (int) $day['id'] ?>">
                    <b><?= e(substr($day['day_name'], 0, 3)) ?></b>
                    <span><strong><?= e($day['title']) ?></strong><small><?= e($day['muscle_group']) ?></small></span>
                    <i class="<?= !empty($day['completed']) ? 'done' : '' ?>"><?= !empty($day['completed']) ? '✓' : '›' ?></i>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</div>

