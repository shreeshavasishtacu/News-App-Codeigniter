<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Create an account</h1>
                <form method="post" action="<?= site_url('register') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full name</label>
                        <input id="name" type="text" name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input id="email" type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password (min 6 chars)</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirm" class="form-label">Confirm password</label>
                        <input id="password_confirm" type="password" name="password_confirm" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Sign up</button>
                </form>
                <p class="small text-muted mt-3 mb-0">Already have an account? <a href="<?= site_url('login') ?>">Sign in</a></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
