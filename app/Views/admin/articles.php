<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $role = session()->get('user_role'); ?>
<h2>Admin Dashboard (<?= esc($role) ?>)</h2>
<p>
    <a href="<?= site_url('/') ?>">View site</a> |
    <a href="<?= site_url('admin/articles/create') ?>">Add News</a>
    <?php if (in_array($role, ['editor', 'admin'], true)): ?>
        | <a href="<?= site_url('admin/categories') ?>">Categories</a>
        | <a href="<?= site_url('admin/comments') ?>">Comments</a>
    <?php endif; ?>
    <?php if ($role === 'admin'): ?>
        | <a href="<?= site_url('admin/users') ?>">Users</a>
    <?php endif; ?>
</p>
<hr>

<p>Total news articles: <?= (int)$stats['articles'] ?></p>
<p>Published: <?= (int)$stats['published'] ?> | Drafts: <?= (int)$stats['drafts'] ?></p>
<p>Pending comments: <?= (int)$stats['pending_comments'] ?></p>
<hr>

<p>
    Filter:
    <a href="<?= site_url('admin/articles?status=all') ?>">All</a> |
    <a href="<?= site_url('admin/articles?status=published') ?>">Published</a> |
    <a href="<?= site_url('admin/articles?status=draft') ?>">Drafts</a>
</p>

<h2>Manage News</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Author</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php if (empty($articles)): ?>
        <tr><td colspan="5">No articles found.</td></tr>
    <?php else: ?>
        <?php foreach ($articles as $a): ?>
            <tr>
                <td><?= esc($a['title']) ?></td>
                <td><?= esc($a['category_name']) ?></td>
                <td><?= esc($a['author_name'] ?? '-') ?></td>
                <td><?= esc(ucfirst($a['status'])) ?></td>
                <td>
                    <a href="<?= site_url('article/' . $a['slug']) ?>">View</a> |
                    <a href="<?= site_url('admin/articles/edit/' . $a['id']) ?>">Edit</a> |
                    <?php if (in_array($role, ['editor', 'admin'], true)): ?>
                        <form method="post" action="<?= site_url('admin/articles/publish/' . $a['id']) ?>" style="display:inline;">
                            <?= csrf_field() ?>
                            <button type="submit"><?= $a['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button>
                        </form> |
                    <?php endif; ?>
                    <form method="post" action="<?= site_url('admin/articles/delete/' . $a['id']) ?>" style="display:inline;" onsubmit="return confirm('Delete this article?');">
                        <?= csrf_field() ?>
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<p><?= $pager->links('admin_articles', 'default_full') ?></p>
<?= $this->endSection() ?>
