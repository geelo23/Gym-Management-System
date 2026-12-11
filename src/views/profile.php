<div class="page-heading"><div><span class="eyebrow">Account</span><h1>Your profile</h1><p>Keep your goals and personal details up to date.</p></div></div>
<div class="profile-grid">
    <section class="panel profile-summary"><div class="avatar large"><?= e(strtoupper(substr($account['name'], 0, 1))) ?></div><h2><?= e($account['name']) ?></h2><p><?= e($account['email']) ?></p><span class="badge"><?= e(ucfirst($account['role'])) ?></span></section>
    <section class="panel">
        <form method="post" action="/profile" class="form-stack">
            <?= form_token() ?>
            <div class="form-grid"><label>Full name<input type="text" name="name" value="<?= e($account['name']) ?>" required></label><label>Email<input type="email" name="email" value="<?= e($account['email']) ?>" required></label></div>
            <div class="form-grid"><label>Experience<select name="experience"><?php foreach (['Beginner','Intermediate','Advanced'] as $level): ?><option <?= strtolower($level) === $account['experience'] ? 'selected' : '' ?>><?= e($level) ?></option><?php endforeach; ?></select></label><label>Goal<select name="goal"><?php foreach (['Build muscle','Increase strength','Lose fat','General fitness'] as $goal): ?><option <?= $goal === $account['goal'] ? 'selected' : '' ?>><?= e($goal) ?></option><?php endforeach; ?></select></label></div>
            <label>New password <small>(leave blank to keep current)</small><input type="password" name="password" minlength="8" autocomplete="new-password"></label>
            <button class="button" type="submit">Save profile</button>
        </form>
    </section>
</div>

