<div class="page-heading program-heading">
    <div><a class="back-link" href="/splits">← All workout splits</a><span class="eyebrow"><?= e($split['difficulty']) ?> program</span><h1><?= e($split['name']) ?></h1><p><?= e($split['description']) ?></p></div>
    <form method="post" action="/splits/select"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="split_id" value="<?= (int) $split['id'] ?>"><button class="button" type="submit"><?= $selectedId === (int) $split['id'] ? 'Current plan ✓' : 'Choose this plan' ?></button></form>
</div>
<div class="day-tabs">
    <?php foreach ($days as $day): ?><a href="/splits/<?= (int) $split['id'] ?>?day=<?= (int) $day['id'] ?>" class="<?= (int) $day['id'] === (int) $activeDay['id'] ? 'active' : '' ?>"><span><?= e(substr($day['day_name'], 0, 3)) ?></span><small><?= e($day['day_type']) ?></small></a><?php endforeach; ?>
</div>
<section class="panel day-detail">
    <div class="panel-heading"><div><span class="eyebrow"><?= e(day_label($activeDay['day_name'])) ?></span><h2><?= e($activeDay['title']) ?></h2><p><?= e($activeDay['muscle_group']) ?></p></div><span class="badge"><?= e($activeDay['day_type']) ?></span></div>
    <?php if ($activeDay['instructions']): ?><p class="instruction"><?= e($activeDay['instructions']) ?></p><?php endif; ?>
    <?php if ($exercises): ?>
        <div class="table-wrap"><table><thead><tr><th>Exercise</th><th>Sets / reps</th><th>Rest</th><th>Equipment</th><th></th></tr></thead><tbody>
        <?php foreach ($exercises as $exercise): ?><tr><td><strong><?= e($exercise['name']) ?></strong><small><?= e($exercise['muscle_group']) ?></small></td><td><?= (int) $exercise['sets'] ?> × <?= e($exercise['reps']) ?></td><td><?= e($exercise['rest_time']) ?></td><td><?= e($exercise['equipment'] ?? 'None') ?></td><td><a href="/exercise/<?= (int) $exercise['exercise_id'] ?>">View →</a></td></tr><?php endforeach; ?>
        </tbody></table></div>
    <?php else: ?><div class="empty-state"><span>☀</span><h3>Recovery day</h3><p>Use this day to rest, walk, stretch, and recharge.</p></div><?php endif; ?>
</section>

