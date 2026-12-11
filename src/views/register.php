<div class="auth-heading">
    <span class="eyebrow">Create account</span>
    <h1>Start your journey</h1>
    <p>Set up your profile and choose a training split.</p>
</div>
<form method="post" action="/register" class="form-card">
    <?= form_token() ?>
    <label>Full name<input type="text" name="name" required autocomplete="name"></label>
    <label>Email address<input type="email" name="email" required autocomplete="email"></label>
    <div class="form-grid">
        <label>Experience<select name="experience"><option>Beginner</option><option>Intermediate</option><option>Advanced</option></select></label>
        <label>Primary goal<select name="goal"><option>Build muscle</option><option>Increase strength</option><option>Lose fat</option><option>General fitness</option></select></label>
    </div>
    <label>Password<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
    <button class="button wide" type="submit">Create account</button>
</form>
<p class="auth-switch">Already registered? <a href="/login">Sign in</a></p>

