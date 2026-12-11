<div class="page-heading">
    <div><span class="eyebrow">Programs</span><h1>Workout splits</h1><p>Choose a plan that fits your experience and schedule.</p></div>
</div>
<div class="split-grid">
    <?php foreach ($splits as $split): ?>
        <article class="split-card">
            <div class="split-card-top"><span class="badge"><?= e($split['difficulty']) ?></span><?php if ($split['popular']): ?><span class="popular">Popular</span><?php endif; ?></div>
            <h2><?= e($split['name']) ?></h2>
            <p><?= e($split['description']) ?></p>
            <div class="split-meta"><span>7-day schedule</span><span><?= (int) $split['workout_days'] ?> training days</span></div>
            <div class="split-actions">
                <a href="/splits/<?= (int) $split['id'] ?>" class="button secondary">View plan</a>
                <form method="post" action="/splits/select"><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="split_id" value="<?= (int) $split['id'] ?>"><button class="text-button" type="submit"><?= $selectedId === (int) $split['id'] ? 'Selected ✓' : 'Select plan →' ?></button></form>
            </div>
        </article>
    <?php endforeach; ?>
</div>

