<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Users &amp; Roles</h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin') ?>">Dashboard</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Name</th><th>Email</th><th>Current Role</th><th class="text-end">Assign Role</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($u['name']) ?></td>
                        <td><?= esc($u['email']) ?></td>
                        <td><span class="badge text-bg-secondary"><?= esc($u['role']) ?></span></td>
                        <td class="text-end">
                            <form method="post" action="<?= site_url('admin/users/role/' . $u['id']) ?>" class="d-inline-flex gap-2">
                                <?= csrf_field() ?>
                                <select name="role" class="form-select form-select-sm w-auto">
                                    <?php foreach ($roles as $r): ?>
                                        <option value="<?= esc($r) ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= esc(ucfirst($r)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-primary btn-sm" type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
