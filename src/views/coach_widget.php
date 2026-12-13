<?php
$coachOpen = ($_SERVER['PATH_INFO'] ?? '/') === '/coach';
$coachConfigured = trim((string) getenv('GEMINI_API_KEY')) !== '';
?>
<div class="coach-widget" data-coach data-token="<?= e(csrf_token()) ?>">
    <button class="coach-launcher" type="button" data-coach-toggle aria-label="Open Fitness Coach" aria-expanded="<?= $coachOpen ? 'true' : 'false' ?>" aria-controls="coach-window">
        <span aria-hidden="true">✦</span>
    </button>
    <section class="coach-window" id="coach-window" data-coach-window role="dialog" aria-label="Fitness Coach" aria-modal="false" <?= $coachOpen ? '' : 'hidden' ?>>
        <div class="coach-panel">
            <header class="coach-window-header">
                <div><span class="chat-avatar">G</span><div><b>Fitness Coach</b><small>Workouts, nutrition, recovery, and more</small></div></div>
                <button class="coach-window-close" type="button" data-coach-close aria-label="Close Fitness Coach">×</button>
            </header>
            <?php if (!$coachConfigured): ?><div class="alert error">Gemini is not connected yet. The site owner must add <code>GEMINI_API_KEY</code> to the Render service environment settings.</div><?php endif; ?>
            <details class="coach-privacy">
                <summary>Privacy and safety details</summary>
                <p>Your question and recent chat are sent to Google to generate a reply. On the free tier, Google may use content to improve its products. Do not include sensitive personal information. Replies are general information, not medical advice.</p>
            </details>
            <div class="coach-messages" data-messages aria-live="polite">
                <article class="chat-message assistant"><span class="chat-avatar">G</span><div><b>GymFit Coach</b><p>Hi! Ask me about workouts, food, recovery, or any other general question. I’ll do my best to help.</p></div></article>
            </div>
            <div class="coach-error" data-error role="alert" hidden></div>
            <form class="coach-form" data-chat-form>
                <label class="sr-only" for="coach-question">Your question</label>
                <textarea id="coach-question" name="question" rows="2" maxlength="2000" placeholder="Ask any general question..." required></textarea>
                <button class="button" type="submit" data-send>Send <span aria-hidden="true">↑</span></button>
            </form>
            <p class="coach-disclaimer">General information only—not medical advice. For injuries, health conditions, or personalized nutrition needs, consult a qualified professional.</p>
        </div>
    </section>
</div>
