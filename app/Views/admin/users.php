<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="nt-bar mb-3">
    <h1 class="h4 mb-0">Users &amp; Roles</h1>
    <a class="btn btn-outline-dark btn-sm" href="<?= site_url('admin/articles') ?>">Back</a>
</div>

<table class="table table-bordered border-dark align-middle">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Change Role</th></tr></thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= esc($u['name']) ?></td>
                <td><?= esc($u['email']) ?></td>
                <td><?= esc($u['role']) ?></td>
                <td>
                    <form method="post" action="<?= site_url('admin/users/role/' . $u['id']) ?>" class="d-inline-flex gap-2">
                        <?= csrf_field() ?>
                        <select name="role" class="form-select form-select-sm border-dark w-auto">
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= esc($r) ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= esc(ucfirst($r)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-dark btn-sm" type="submit">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
