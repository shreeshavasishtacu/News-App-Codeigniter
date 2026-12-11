<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $role = session()->get('user_role'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">Articles</h1>
        <?php if ($role === 'reporter'): ?>
            <p class="small text-muted mb-0">Reporter view: showing only your own articles.</p>
        <?php endif; ?>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin') ?>">Dashboard</a>
        <a class="btn btn-primary btn-sm" href="<?= site_url('admin/articles/create') ?>">+ New Article</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Editorial Queue</span>
        <div class="btn-group btn-group-sm">
            <a class="btn <?= $statusFilter === 'all' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= site_url('admin/articles?status=all') ?>">All</a>
            <a class="btn <?= $statusFilter === 'published' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= site_url('admin/articles?status=published') ?>">Published</a>
            <a class="btn <?= $statusFilter === 'draft' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= site_url('admin/articles?status=draft') ?>">Drafts</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($articles)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No articles found.</td></tr>
                <?php else: ?>
                    <?php foreach ($articles as $a): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($a['title']) ?></td>
                            <td><?= esc($a['category_name']) ?></td>
                            <td class="small"><?= esc($a['author_name'] ?? '—') ?></td>
                            <td>
                                <span class="badge <?= $a['status'] === 'published' ? 'text-bg-success' : 'text-bg-warning' ?>">
                                    <?= esc(ucfirst($a['status'])) ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('article/' . $a['slug']) ?>">View</a>
                                <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/articles/edit/' . $a['id']) ?>">Edit</a>
                                <?php if (in_array($role, ['editor', 'admin'], true)): ?>
                                    <form method="post" action="<?= site_url('admin/articles/publish/' . $a['id']) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-outline-success btn-sm" type="submit">
                                            <?= $a['status'] === 'published' ? 'Unpublish' : 'Publish' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="<?= site_url('admin/articles/delete/' . $a['id']) ?>" class="d-inline" onsubmit="return confirm('Delete this article?');">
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
    <?= $pager->links('admin_articles', 'default_full') ?>
</div>
<?= $this->endSection() ?>
