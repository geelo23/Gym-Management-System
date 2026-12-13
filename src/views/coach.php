<div class="page-heading">
    <div><span class="eyebrow">Your training companion</span><h1>Fitness Coach</h1><p>Ask about workouts, nutrition, recovery, or other general questions.</p></div>
</div>
<section class="coach-panel" data-coach data-token="<?= e(csrf_token()) ?>">
    <?php if (!$configured): ?><div class="alert error">Gemini is not connected yet. The site owner must add <code>GEMINI_API_KEY</code> to the Render service environment settings.</div><?php endif; ?>
    <div class="coach-notice"><strong>Powered by Gemini</strong><span>Your question and recent chat are sent to Google to generate a reply. On the free tier, Google may use content to improve its products. Do not include sensitive personal information. Replies are general information, not medical advice.</span></div>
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
</section>
