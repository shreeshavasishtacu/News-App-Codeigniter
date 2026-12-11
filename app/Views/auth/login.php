<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto nt-auth-box">
    <h1 class="h4 border-bottom border-dark pb-2 mb-3">Sign in</h1>
    <form method="post" action="<?= site_url('login') ?>" class="nt-box">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" class="form-control border-dark" value="<?= esc(old('email')) ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control border-dark" required>
        </div>
        <button type="submit" class="btn btn-dark w-100">Login</button>
    </form>
    <p class="small mt-2">New user? <a class="text-dark" href="<?= site_url('register') ?>">Sign up</a></p>
    <div class="nt-box small">
        <strong>Demo Accounts (4 roles):</strong><br>
        Admin: <code>admin@newstech.local</code> / <code>Admin@123</code><br>
        Editor: <code>editor@newstech.local</code> / <code>Editor@123</code><br>
        Reporter: <code>reporter@newstech.local</code> / <code>Reporter@123</code><br>
        Reader: <code>reader@newstech.local</code> / <code>Reader@123</code>
    </div>
</div>
<?= $this->endSection() ?>
