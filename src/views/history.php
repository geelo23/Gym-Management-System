<div class="page-heading"><div><span class="eyebrow">Training log</span><h1>Workout history</h1><p>Review completed sessions and consistency.</p></div></div>
<div class="stats-grid">
    <?= stat_card('Completed sessions', $total, '✓', 'green') ?>
    <?= stat_card('This month', $monthTotal, '◷', 'blue') ?>
    <?= stat_card('Current streak', $streak . ' days', '↗', 'orange') ?>
</div>
<section class="panel">
    <div class="table-wrap"><table><thead><tr><th>Date</th><th>Workout</th><th>Program</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($history as $row): ?><tr><td><?= e(date('M j, Y', strtotime($row['workout_date']))) ?></td><td><strong><?= e($row['title']) ?></strong><small><?= e($row['muscle_group']) ?></small></td><td><?= e($row['split_name']) ?></td><td><?= status_badge('Completed') ?></td></tr><?php endforeach; ?>
    <?php if (!$history): ?><tr><td colspan="4"><div class="empty-state"><span>◷</span><h3>No workouts yet</h3><p>Complete a session to begin your history.</p></div></td></tr><?php endif; ?>
    </tbody></table></div>
</section>

