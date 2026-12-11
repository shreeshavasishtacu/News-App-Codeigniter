<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $role = session()->get('user_role'); ?>
<div class="nt-bar mb-3">
    <div>
        <h1 class="h4 mb-0">Newsroom (<?= esc($role) ?>)</h1>
        <p class="small mb-0">
            Articles: <?= (int)$stats['articles'] ?> |
            Published: <?= (int)$stats['published'] ?> |
            Drafts: <?= (int)$stats['drafts'] ?> |
            Pending Comments: <?= (int)$stats['pending_comments'] ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-dark btn-sm" href="<?= site_url('admin/articles/create') ?>">+ Add Article</a>
        <?php if (in_array($role, ['editor', 'admin'], true)): ?>
            <a class="btn btn-outline-dark btn-sm" href="<?= site_url('admin/categories') ?>">Categories</a>
            <a class="btn btn-outline-dark btn-sm" href="<?= site_url('admin/comments') ?>">Comments</a>
        <?php endif; ?>
        <?php if ($role === 'admin'): ?>
            <a class="btn btn-outline-dark btn-sm" href="<?= site_url('admin/users') ?>">Users</a>
        <?php endif; ?>
    </div>
</div>

<div class="mb-2 d-flex gap-2 small">
    <span>Filter:</span>
    <a class="text-dark <?= $statusFilter === 'all' ? 'fw-bold' : '' ?>" href="<?= site_url('admin/articles?status=all') ?>">All</a> |
    <a class="text-dark <?= $statusFilter === 'published' ? 'fw-bold' : '' ?>" href="<?= site_url('admin/articles?status=published') ?>">Published</a> |
    <a class="text-dark <?= $statusFilter === 'draft' ? 'fw-bold' : '' ?>" href="<?= site_url('admin/articles?status=draft') ?>">Drafts</a>
</div>

<table class="table table-bordered border-dark align-middle">
    <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Author</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($articles)): ?>
            <tr><td colspan="5">No articles found.</td></tr>
        <?php else: ?>
            <?php foreach ($articles as $a): ?>
                <tr>
                    <td><?= esc($a['title']) ?></td>
                    <td><?= esc($a['category_name']) ?></td>
                    <td class="small"><?= esc($a['author_name'] ?? '—') ?></td>
                    <td><?= esc(ucfirst($a['status'])) ?></td>
                    <td class="text-nowrap">
                        <a class="text-dark me-2" href="<?= site_url('article/' . $a['slug']) ?>">View</a>
                        <a class="text-dark me-2" href="<?= site_url('admin/articles/edit/' . $a['id']) ?>">Edit</a>
                        <?php if (in_array($role, ['editor', 'admin'], true)): ?>
                            <form method="post" action="<?= site_url('admin/articles/publish/' . $a['id']) ?>" class="d-inline me-2">
                                <?= csrf_field() ?>
                                <button class="btn btn-link text-dark p-0 align-baseline" type="submit">
                                    <?= $a['status'] === 'published' ? 'Unpublish' : 'Publish' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                        <form method="post" action="<?= site_url('admin/articles/delete/' . $a['id']) ?>" class="d-inline" onsubmit="return confirm('Delete this article?');">
                            <?= csrf_field() ?>
                            <button class="btn btn-link text-dark p-0 align-baseline" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="mt-3"><?= $pager->links('admin_articles', 'default_full') ?></div>
<?= $this->endSection() ?>
