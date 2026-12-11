<div class="auth-heading">
    <span class="eyebrow">Member access</span>
    <h1>Welcome back</h1>
    <p>Sign in to continue your training plan.</p>
</div>
<form method="post" action="/login" class="form-card">
    <?= form_token() ?>
    <label>Email address<input type="email" name="email" required autocomplete="email" placeholder="you@example.com"></label>
    <label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="••••••••"></label>
    <button class="button wide" type="submit">Sign in</button>
</form>
<p class="auth-switch">New to GymFit? <a href="/register">Create an account</a></p>
<div class="demo-accounts"><b>Demo accounts</b><span>Admin: admin@gymfit.test / admin123</span><span>Member: member@gymfit.test / member123</span></div>

