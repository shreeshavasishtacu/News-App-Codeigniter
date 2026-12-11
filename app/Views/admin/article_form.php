<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = !empty($article);
$role   = session()->get('user_role');
$action = $isEdit ? site_url('admin/articles/edit/' . $article['id']) : site_url('admin/articles/create');
?>
<div class="nt-form-box">
    <div class="nt-bar mb-3">
        <h1 class="h4 mb-0"><?= $isEdit ? 'Edit Article' : 'New Article' ?></h1>
        <a class="btn btn-outline-dark btn-sm" href="<?= site_url('admin/articles') ?>">Back</a>
    </div>

    <form id="article-editor-form" method="post" action="<?= $action ?>" enctype="multipart/form-data" class="nt-box">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input id="title" type="text" name="title" class="form-control border-dark" value="<?= esc(old('title', $article['title'] ?? '')) ?>" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-select border-dark" required>
                    <?php $selectedCat = old('category_id', $article['category_id'] ?? ''); ?>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= (string)$selectedCat === (string)$c['id'] ? 'selected' : '' ?>>
                            <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <?php if (in_array($role, ['editor', 'admin'], true)): ?>
                    <?php $selectedStatus = old('status', $article['status'] ?? 'draft'); ?>
                    <select id="status" name="status" class="form-select border-dark">
                        <option value="draft" <?= $selectedStatus === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $selectedStatus === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                <?php else: ?>
                    <input id="status" type="text" class="form-control border-dark" value="Draft (Editors publish)" disabled>
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <label for="summary" class="form-label">Summary</label>
            <textarea id="summary" name="summary" rows="2" class="form-control border-dark" required><?= esc(old('summary', $article['summary'] ?? '')) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea id="body" name="body" rows="6" class="form-control border-dark" required><?= esc(old('body', $article['body'] ?? '')) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image (JPG, PNG, WebP, max 2 MB)</label>
            <?php if (!empty($article['image'])): ?>
                <div class="mb-2"><img src="<?= base_url('uploads/' . $article['image']) ?>" alt="Current cover" class="nt-thumb border border-dark"></div>
            <?php endif; ?>
            <input id="image" type="file" name="image" class="form-control border-dark" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div id="client-form-error" class="alert alert-light border border-dark d-none"></div>
        <button type="submit" class="btn btn-dark"><?= $isEdit ? 'Save Changes' : 'Save Article' ?></button>
    </form>
</div>
<?= $this->endSection() ?>
