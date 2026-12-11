<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="nt-bar mb-3">
    <h1 class="h4 mb-0">Moderate Comments</h1>
    <a class="btn btn-outline-dark btn-sm" href="<?= site_url('admin/articles') ?>">Back</a>
</div>

<div class="mb-2 d-flex gap-2 small">
    <a class="text-dark <?= $status === 'all' ? 'fw-bold' : '' ?>" href="<?= site_url('admin/comments?status=all') ?>">All</a> |
    <a class="text-dark <?= $status === 'pending' ? 'fw-bold' : '' ?>" href="<?= site_url('admin/comments?status=pending') ?>">Pending</a> |
    <a class="text-dark <?= $status === 'approved' ? 'fw-bold' : '' ?>" href="<?= site_url('admin/comments?status=approved') ?>">Approved</a> |
    <a class="text-dark <?= $status === 'rejected' ? 'fw-bold' : '' ?>" href="<?= site_url('admin/comments?status=rejected') ?>">Rejected</a>
</div>

<table class="table table-bordered border-dark align-middle">
    <thead><tr><th>Article</th><th>Author</th><th>Comment</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
        <?php if (empty($comments)): ?>
            <tr><td colspan="5">No comments found.</td></tr>
        <?php else: ?>
            <?php foreach ($comments as $c): ?>
                <tr>
                    <td><a class="text-dark" href="<?= site_url('article/' . $c['article_slug']) ?>"><?= esc($c['article_title']) ?></a></td>
                    <td><?= esc($c['author_name']) ?></td>
                    <td class="small"><?= esc($c['body']) ?></td>
                    <td><?= esc(ucfirst($c['status'])) ?></td>
                    <td class="text-nowrap">
                        <form method="post" action="<?= site_url('admin/comments/moderate/' . $c['id'] . '/approved') ?>" class="d-inline me-2">
                            <?= csrf_field() ?>
                            <button class="btn btn-link text-dark p-0 align-baseline" type="submit">Approve</button>
                        </form>
                        <form method="post" action="<?= site_url('admin/comments/moderate/' . $c['id'] . '/rejected') ?>" class="d-inline me-2">
                            <?= csrf_field() ?>
                            <button class="btn btn-link text-dark p-0 align-baseline" type="submit">Reject</button>
                        </form>
                        <form method="post" action="<?= site_url('admin/comments/delete/' . $c['id']) ?>" class="d-inline">
                            <?= csrf_field() ?>
                            <button class="btn btn-link text-dark p-0 align-baseline" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="mt-3"><?= $pager->links('admin_comments', 'default_full') ?></div>
<?= $this->endSection() ?>
