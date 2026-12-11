<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<p><a href="<?= site_url('admin/articles') ?>">Back to admin</a></p>
<hr>

<h2>Moderate Comments</h2>
<p>
    <a href="<?= site_url('admin/comments?status=all') ?>">All</a> |
    <a href="<?= site_url('admin/comments?status=pending') ?>">Pending</a> |
    <a href="<?= site_url('admin/comments?status=approved') ?>">Approved</a> |
    <a href="<?= site_url('admin/comments?status=rejected') ?>">Rejected</a>
</p>

<table border="1" cellpadding="5">
    <tr><th>Article</th><th>Author</th><th>Comment</th><th>Status</th><th>Actions</th></tr>
    <?php if (empty($comments)): ?>
        <tr><td colspan="5">No comments found.</td></tr>
    <?php else: ?>
        <?php foreach ($comments as $c): ?>
            <tr>
                <td><a href="<?= site_url('article/' . $c['article_slug']) ?>"><?= esc($c['article_title']) ?></a></td>
                <td><?= esc($c['author_name']) ?></td>
                <td><?= esc($c['body']) ?></td>
                <td><?= esc(ucfirst($c['status'])) ?></td>
                <td>
                    <form method="post" action="<?= site_url('admin/comments/moderate/' . $c['id'] . '/approved') ?>" style="display:inline;">
                        <?= csrf_field() ?>
                        <button type="submit">Approve</button>
                    </form>
                    <form method="post" action="<?= site_url('admin/comments/moderate/' . $c['id'] . '/rejected') ?>" style="display:inline;">
                        <?= csrf_field() ?>
                        <button type="submit">Reject</button>
                    </form>
                    <form method="post" action="<?= site_url('admin/comments/delete/' . $c['id']) ?>" style="display:inline;">
                        <?= csrf_field() ?>
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<p><?= $pager->links('admin_comments', 'default_full') ?></p>
<?= $this->endSection() ?>
