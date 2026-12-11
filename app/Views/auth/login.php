<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>Sign in</h2>

<form method="post" action="<?= site_url('login') ?>">
    <?= csrf_field() ?>
    Email:<br>
    <input type="email" name="email" value="<?= esc(old('email')) ?>" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Sign in</button>
</form>

<p>New user? <a href="<?= site_url('register') ?>">Sign up</a></p>
<p><small>
    Admin: admin@newstech.local / Admin@123<br>
    Editor: editor@newstech.local / Editor@123<br>
    Reporter: reporter@newstech.local / Reporter@123<br>
    Reader: reader@newstech.local / Reader@123
</small></p>
<?= $this->endSection() ?>
