<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = !empty($article);
$role   = session()->get('user_role');
$action = $isEdit ? site_url('admin/articles/edit/' . $article['id']) : site_url('admin/articles/create');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Article' : 'Create Article' ?></h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin/articles') ?>">Back to Articles</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form id="article-editor-form" method="post" action="<?= $action ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input id="title" type="text" name="title" class="form-control" value="<?= esc(old('title', $article['title'] ?? '')) ?>" required minlength="3">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="category_id" class="form-label">Category</label>
                    <select id="category_id" name="category_id" class="form-select" required>
                        <?php $selectedCat = old('category_id', $article['category_id'] ?? ''); ?>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= (string)$selectedCat === (string)$cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Workflow Status</label>
                    <?php if (in_array($role, ['editor', 'admin'], true)): ?>
                        <?php $selectedStatus = old('status', $article['status'] ?? 'draft'); ?>
                        <select id="status" name="status" class="form-select">
                            <option value="draft" <?= $selectedStatus === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= $selectedStatus === 'published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    <?php else: ?>
                        <input id="status" type="text" class="form-control" value="Draft (Editors publish)" disabled>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3">
                <label for="summary" class="form-label">Summary</label>
                <textarea id="summary" name="summary" rows="2" class="form-control" required minlength="5"><?= esc(old('summary', $article['summary'] ?? '')) ?></textarea>
            </div>

            <div class="mb-3">
                <label for="body" class="form-label">Body</label>
                <textarea id="body" name="body" rows="6" class="form-control" required minlength="10"><?= esc(old('body', $article['body'] ?? '')) ?></textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Cover Image (JPG, PNG, WebP, max 2 MB)</label>
                <?php if (!empty($article['image'])): ?>
                    <div class="mb-2">
                        <img src="<?= base_url('uploads/' . $article['image']) ?>" alt="Current cover" class="nt-preview-img rounded border">
                    </div>
                <?php endif; ?>
                <input id="image" type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <div id="client-form-error" class="alert alert-danger d-none"></div>

            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Save Article' ?></button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
