<section class="hero">
    <div>
        <span class="eyebrow">Structured fitness, simplified</span>
        <h1>Train smarter.<br><em>Progress visibly.</em></h1>
        <p>Choose a proven weekly split, follow every exercise, and keep your training history in one focused workspace.</p>
        <div class="hero-actions"><a class="button" href="/register">Start training</a><a class="button ghost" href="/login">Member login</a></div>
    </div>
    <div class="hero-card">
        <span>Featured program</span>
        <h2>Push / Pull / Legs</h2>
        <p>6 training days · 3 focused sessions</p>
        <div class="mini-week"><?php foreach (['M','T','W','T','F','S','S'] as $i => $letter): ?><b class="<?= $i < 3 ? 'done' : '' ?>"><?= e($letter) ?></b><?php endforeach; ?></div>
        <a href="/splits">Explore workout splits →</a>
    </div>
</section>

