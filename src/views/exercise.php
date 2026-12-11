<a class="back-link" href="javascript:history.back()">← Back</a>
<section class="exercise-hero">
    <div>
        <span class="eyebrow"><?= e($exercise['muscle_group']) ?> · <?= e($exercise['difficulty']) ?></span>
        <h1><?= e($exercise['name']) ?></h1>
        <p><?= e($exercise['description']) ?></p>
        <div class="detail-pills"><span>Equipment: <b><?= e($exercise['equipment'] ?? 'None') ?></b></span><span>Level: <b><?= e($exercise['difficulty']) ?></b></span></div>
    </div>
    <div class="exercise-visual"><?= $exercise['image_url'] ? '<img src="' . e($exercise['image_url']) . '" alt="' . e($exercise['name']) . '">' : '<span>' . e(substr($exercise['name'], 0, 1)) . '</span>' ?><small>Exercise demonstration</small></div>
</section>
<section class="panel">
    <span class="eyebrow">Technique</span><h2>How to perform it</h2><p class="instructions"><?= e($exercise['instructions']) ?></p>
    <?php if ($exercise['video_url']): ?><a class="button secondary" target="_blank" rel="noopener" href="<?= e($exercise['video_url']) ?>">Watch demonstration</a><?php endif; ?>
</section>

