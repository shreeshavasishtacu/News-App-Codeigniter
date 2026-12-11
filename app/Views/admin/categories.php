<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="nt-bar mb-3">
    <h1 class="h4 mb-0">Manage Categories</h1>
    <a class="btn btn-outline-dark btn-sm" href="<?= site_url('admin/articles') ?>">Back</a>
</div>

<form method="post" action="<?= site_url('admin/categories/store') ?>" class="d-flex gap-2 mb-4 nt-auth-box ms-0">
    <?= csrf_field() ?>
    <input type="text" name="name" class="form-control border-dark" placeholder="New category name" value="<?= esc(old('name')) ?>" required>
    <button type="submit" class="btn btn-dark">Add</button>
</form>

<table class="table table-bordered border-dark align-middle">
    <thead><tr><th>Name</th><th>Slug</th><th>Articles</th><th>Action</th></tr></thead>
    <tbody>
        <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= esc($c['name']) ?></td>
                <td><code><?= esc($c['slug']) ?></code></td>
                <td><?= (int)$c['total_articles'] ?></td>
                <td>
                    <form method="post" action="<?= site_url('admin/categories/delete/' . $c['id']) ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-dark btn-sm" <?= (int)$c['total_articles'] > 0 ? 'disabled' : '' ?>>Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
