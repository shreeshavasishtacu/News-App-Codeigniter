<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Manage Categories</h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin') ?>">Dashboard</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Add Category</div>
            <div class="card-body">
                <form method="post" action="<?= site_url('admin/categories/store') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="cat-name" class="form-label">Category Name</label>
                        <input id="cat-name" type="text" name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Add Category</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Categories</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Name</th><th>Slug</th><th>Articles</th><th class="text-end">Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($cat['name']) ?></td>
                                <td><code><?= esc($cat['slug']) ?></code></td>
                                <td><?= (int)$cat['total_articles'] ?></td>
                                <td class="text-end">
                                    <form method="post" action="<?= site_url('admin/categories/delete/' . $cat['id']) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm" <?= (int)$cat['total_articles'] > 0 ? 'disabled' : '' ?>>Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
