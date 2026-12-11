<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<p><a href="<?= site_url('admin/articles') ?>">Back to admin</a></p>
<hr>

<h2>Users &amp; Roles</h2>

<table border="1" cellpadding="5">
    <tr><th>Name</th><th>Email</th><th>Role</th><th>Change Role</th></tr>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= esc($u['name']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><?= esc($u['role']) ?></td>
            <td>
                <form method="post" action="<?= site_url('admin/users/role/' . $u['id']) ?>" style="display:inline;">
                    <?= csrf_field() ?>
                    <select name="role">
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= esc($r) ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= esc(ucfirst($r)) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Save</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?= $this->endSection() ?>
