<div class="page-heading">
    <div><span class="eyebrow">Workout tracker</span><h1><?= e($day['title']) ?></h1><p><?= e(day_label($day['day_name'])) ?> · <?= e($day['muscle_group']) ?></p></div>
    <form method="get" class="inline-form"><input type="hidden" name="day" value="<?= (int) $day['id'] ?>"><label>Workout date<input type="date" name="date" value="<?= e($date) ?>"></label><button class="button secondary" type="submit">Load</button></form>
</div>
<div class="day-tabs compact">
    <?php foreach ($allDays as $item): ?><a href="/tracker?day=<?= (int) $item['id'] ?>&date=<?= e($date) ?>" class="<?= (int) $item['id'] === (int) $day['id'] ? 'active' : '' ?>"><?= e(substr($item['day_name'], 0, 3)) ?></a><?php endforeach; ?>
</div>
<?php if ($exercises): ?>
<form method="post" action="/tracker" class="tracker-form">
    <?= form_token() ?><input type="hidden" name="day_id" value="<?= (int) $day['id'] ?>"><input type="hidden" name="date" value="<?= e($date) ?>">
    <div class="tracker-list">
        <?php foreach ($exercises as $exercise): ?>
            <article class="tracker-row">
                <label class="check-control"><input type="checkbox" name="completed[<?= (int) $exercise['day_exercise_id'] ?>]" value="1" <?= !empty($exercise['completed']) ? 'checked' : '' ?>><span>✓</span></label>
                <div class="tracker-name"><strong><?= e($exercise['name']) ?></strong><small><?= e($exercise['muscle_group']) ?> · <?= (int) $exercise['sets'] ?> × <?= e($exercise['reps']) ?></small></div>
                <label>Sets<input type="number" min="0" name="sets[<?= (int) $exercise['day_exercise_id'] ?>]" value="<?= e($exercise['sets_completed'] ?? 0) ?>"></label>
                <label>Reps<input type="text" name="reps[<?= (int) $exercise['day_exercise_id'] ?>]" value="<?= e($exercise['reps_completed'] ?? '') ?>" placeholder="<?= e($exercise['reps']) ?>"></label>
                <label>Weight<input type="text" name="weight[<?= (int) $exercise['day_exercise_id'] ?>]" value="<?= e($exercise['weight_used'] ?? '') ?>" placeholder="kg"></label>
            </article>
        <?php endforeach; ?>
    </div>
    <div class="save-bar"><span><?= count($exercises) ?> exercises in this session</span><button class="button" type="submit">Save workout progress</button></div>
</form>
<?php else: ?>
<div class="empty-state large"><span>☀</span><h2>Recovery day</h2><p>There are no exercises scheduled. Rest, hydrate, and return refreshed.</p></div>
<?php endif; ?>

