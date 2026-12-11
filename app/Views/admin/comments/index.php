<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Moderate Comments</h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin') ?>">Dashboard</a>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Reader Comments</span>
        <div class="btn-group btn-group-sm">
            <a class="btn <?= $status === 'all' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= site_url('admin/comments?status=all') ?>">All</a>
            <a class="btn <?= $status === 'pending' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= site_url('admin/comments?status=pending') ?>">Pending</a>
            <a class="btn <?= $status === 'approved' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= site_url('admin/comments?status=approved') ?>">Approved</a>
            <a class="btn <?= $status === 'rejected' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= site_url('admin/comments?status=rejected') ?>">Rejected</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Article</th><th>Author</th><th>Comment</th><th>Status</th><th class="text-end">Moderation</th></tr>
            </thead>
            <tbody>
                <?php if (empty($comments)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No comments found.</td></tr>
                <?php else: ?>
                    <?php foreach ($comments as $c): ?>
                        <tr>
                            <td><a href="<?= site_url('article/' . $c['article_slug']) ?>"><?= esc($c['article_title']) ?></a></td>
                            <td><?= esc($c['author_name']) ?></td>
                            <td class="small"><?= esc($c['body']) ?></td>
                            <td>
                                <span class="badge <?= $c['status'] === 'approved' ? 'text-bg-success' : ($c['status'] === 'pending' ? 'text-bg-warning' : 'text-bg-secondary') ?>">
                                    <?= esc(ucfirst($c['status'])) ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <form method="post" action="<?= site_url('admin/comments/moderate/' . $c['id'] . '/approved') ?>" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-outline-success btn-sm" type="submit">Approve</button>
                                </form>
                                <form method="post" action="<?= site_url('admin/comments/moderate/' . $c['id'] . '/rejected') ?>" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-outline-warning btn-sm" type="submit">Reject</button>
                                </form>
                                <form method="post" action="<?= site_url('admin/comments/delete/' . $c['id']) ?>" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    <?= $pager->links('admin_comments', 'default_full') ?>
</div>
<?= $this->endSection() ?>
