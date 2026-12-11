<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>Create an account</h2>

<form method="post" action="<?= site_url('register') ?>">
    <?= csrf_field() ?>
    Full name:<br>
    <input type="text" name="name" value="<?= esc(old('name')) ?>" required><br><br>

    Email:<br>
    <input type="email" name="email" value="<?= esc(old('email')) ?>" required><br><br>

    Password (at least 6 characters):<br>
    <input type="password" name="password" required><br><br>

    Confirm password:<br>
    <input type="password" name="password_confirm" required><br><br>

    <button type="submit">Sign up</button>
</form>

<p>Already have an account? <a href="<?= site_url('login') ?>">Sign in</a></p>
<?= $this->endSection() ?>
