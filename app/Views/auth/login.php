<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Sign in</h1>
                <form method="post" action="<?= site_url('login') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input id="email" type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Sign in</button>
                </form>

                <p class="small text-muted mt-3 mb-3">
                    New reader? <a href="<?= site_url('register') ?>">Create an account</a>
                </p>

                <div class="border-top pt-3 small text-muted">
                    <strong>Demo Accounts (all 4 roles):</strong>
                    <ul class="mb-0 mt-1">
                        <li>Admin: <code>admin@newstech.local</code> / <code>Admin@123</code></li>
                        <li>Editor: <code>editor@newstech.local</code> / <code>Editor@123</code></li>
                        <li>Reporter: <code>reporter@newstech.local</code> / <code>Reporter@123</code></li>
                        <li>Reader: <code>reader@newstech.local</code> / <code>Reader@123</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
