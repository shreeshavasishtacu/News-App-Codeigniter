<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<p><a href="<?= site_url('admin/articles') ?>">Back to admin</a></p>
<hr>

<h2>Categories</h2>

<form method="post" action="<?= site_url('admin/categories/store') ?>">
    <?= csrf_field() ?>
    New category:<br>
    <input type="text" name="name" value="<?= esc(old('name')) ?>" required>
    <button type="submit">Add</button>
</form>
<br>

<table border="1" cellpadding="5">
    <tr><th>Name</th><th>Slug</th><th>Articles</th><th>Delete</th></tr>
    <?php foreach ($categories as $c): ?>
        <tr>
            <td>
                <form method="post" action="<?= site_url('admin/categories/update/' . $c['id']) ?>">
                    <?= csrf_field() ?>
                    <input type="text" name="name" value="<?= esc($c['name']) ?>" required>
                    <button type="submit">Save</button>
                </form>
            </td>
            <td><?= esc($c['slug']) ?></td>
            <td><?= (int)$c['total_articles'] ?></td>
            <td>
                <form method="post" action="<?= site_url('admin/categories/delete/' . $c['id']) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" <?= (int)$c['total_articles'] > 0 ? 'disabled' : '' ?>>Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?= $this->endSection() ?>
