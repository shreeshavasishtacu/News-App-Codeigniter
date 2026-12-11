<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto nt-auth-box">
    <h1 class="h4 border-bottom border-dark pb-2 mb-3">Create an account</h1>
    <form method="post" action="<?= site_url('register') ?>" class="nt-box">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="name" class="form-label">Full name</label>
            <input id="name" type="text" name="name" class="form-control border-dark" value="<?= esc(old('name')) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" class="form-control border-dark" value="<?= esc(old('email')) ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control border-dark" required>
        </div>
        <div class="mb-3">
            <label for="password_confirm" class="form-label">Confirm password</label>
            <input id="password_confirm" type="password" name="password_confirm" class="form-control border-dark" required>
        </div>
        <button type="submit" class="btn btn-dark w-100">Sign up</button>
    </form>
</div>
<?= $this->endSection() ?>
