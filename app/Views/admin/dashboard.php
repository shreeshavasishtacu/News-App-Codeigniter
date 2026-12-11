<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $role = session()->get('user_role'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Newsroom Dashboard</h1>
        <p class="text-muted small mb-0">Signed in as <strong><?= esc(session()->get('user_name')) ?></strong> (Role: <code><?= esc($role) ?></code>)</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary btn-sm" href="<?= site_url('admin/articles/create') ?>">+ New Article</a>
        <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/articles') ?>">Articles</a>
        <?php if (in_array($role, ['editor', 'admin'], true)): ?>
            <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin/categories') ?>">Categories</a>
            <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin/comments') ?>">Comments</a>
        <?php endif; ?>
        <?php if ($role === 'admin'): ?>
            <a class="btn btn-outline-dark btn-sm" href="<?= site_url('admin/users') ?>">Users &amp; Roles</a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-6 col-md-4 col-lg-2"><div class="card shadow-sm"><div class="card-body"><div class="small text-muted">Articles</div><div class="h4 mb-0"><?= (int)$stats['articles'] ?></div></div></div></div>
    <div class="col-6 col-md-4 col-lg-2"><div class="card shadow-sm"><div class="card-body"><div class="small text-muted">Published</div><div class="h4 mb-0 text-success"><?= (int)$stats['published'] ?></div></div></div></div>
    <div class="col-6 col-md-4 col-lg-2"><div class="card shadow-sm"><div class="card-body"><div class="small text-muted">Drafts</div><div class="h4 mb-0 text-warning"><?= (int)$stats['drafts'] ?></div></div></div></div>
    <div class="col-6 col-md-4 col-lg-2"><div class="card shadow-sm"><div class="card-body"><div class="small text-muted">Categories</div><div class="h4 mb-0"><?= (int)$stats['categories'] ?></div></div></div></div>
    <div class="col-6 col-md-4 col-lg-2"><div class="card shadow-sm"><div class="card-body"><div class="small text-muted">Pending Comments</div><div class="h4 mb-0 text-danger"><?= (int)$stats['pending_comments'] ?></div></div></div></div>
    <div class="col-6 col-md-4 col-lg-2"><div class="card shadow-sm"><div class="card-body"><div class="small text-muted">Users</div><div class="h4 mb-0"><?= (int)$stats['users'] ?></div></div></div></div>
</div>
<?= $this->endSection() ?>
