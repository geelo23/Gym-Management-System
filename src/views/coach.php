<div class="page-heading">
    <div><span class="eyebrow">Your training companion</span><h1>Fitness Coach</h1><p>Ask common questions about workouts, exercise technique, recovery, or protein-rich foods.</p></div>
</div>
<section class="coach-panel" data-coach data-token="<?= e(csrf_token()) ?>">
    <div class="coach-notice"><strong>Free built-in coach</strong><span>Answers common fitness FAQs locally. Your messages are not sent to an external AI service. Responses are general guidance, not medical advice.</span></div>
    <div class="coach-messages" data-messages aria-live="polite">
        <article class="chat-message assistant"><span class="chat-avatar">G</span><div><b>GymFit Coach</b><p>Hi! I can help you choose a workout, explain an exercise, plan recovery, or compare protein in common foods. What would you like to know?</p></div></article>
    </div>
    <div class="coach-error" data-error role="alert" hidden></div>
    <form class="coach-form" data-chat-form>
        <label class="sr-only" for="coach-question">Your question</label>
        <textarea id="coach-question" name="question" rows="2" maxlength="2000" placeholder="Ask your fitness or nutrition question..." required></textarea>
        <button class="button" type="submit" data-send>Send <span aria-hidden="true">↑</span></button>
    </form>
    <p class="coach-disclaimer">General information only—not medical advice. For injuries, health conditions, or personalized nutrition needs, consult a qualified professional.</p>
</section>
