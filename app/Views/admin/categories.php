<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<p><a href="<?= site_url('admin/articles') ?>">Back to admin</a></p>
<hr>

<h2>Manage Categories</h2>

<form method="post" action="<?= site_url('admin/categories/store') ?>">
    <?= csrf_field() ?>
    Category Name:<br>
    <input type="text" name="name" value="<?= esc(old('name')) ?>" required>
    <button type="submit">Add Category</button>
</form>
<br>

<table border="1" cellpadding="5">
    <tr><th>Name</th><th>Slug</th><th>Articles</th><th>Action</th></tr>
    <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= esc($c['name']) ?></td>
            <td><?= esc($c['slug']) ?></td>
            <td><?= (int)$c['total_articles'] ?></td>
            <td>
                <form method="post" action="<?= site_url('admin/categories/delete/' . $c['id']) ?>" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" <?= (int)$c['total_articles'] > 0 ? 'disabled' : '' ?>>Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?= $this->endSection() ?>
