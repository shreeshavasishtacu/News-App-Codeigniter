<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = !empty($article);
$role   = session()->get('user_role');
$action = $isEdit ? site_url('admin/articles/edit/' . $article['id']) : site_url('admin/articles/create');
?>
<p><a href="<?= site_url('admin/articles') ?>">Back to admin</a></p>
<hr>

<h2><?= $isEdit ? 'Edit News' : 'Add News' ?></h2>

<form id="article-editor-form" method="post" action="<?= $action ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    Title:<br>
    <input id="title" type="text" name="title" size="50" value="<?= esc(old('title', $article['title'] ?? '')) ?>" required><br><br>

    Category:<br>
    <select id="category_id" name="category_id" required>
        <?php $selectedCat = old('category_id', $article['category_id'] ?? ''); ?>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (string)$selectedCat === (string)$c['id'] ? 'selected' : '' ?>>
                <?= esc($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    Status:<br>
    <?php if (in_array($role, ['editor', 'admin'], true)): ?>
        <?php $selectedStatus = old('status', $article['status'] ?? 'draft'); ?>
        <select id="status" name="status">
            <option value="draft" <?= $selectedStatus === 'draft' ? 'selected' : '' ?>>Draft</option>
            <option value="published" <?= $selectedStatus === 'published' ? 'selected' : '' ?>>Published</option>
        </select>
    <?php else: ?>
        <input type="text" value="Draft (Editors publish)" disabled>
    <?php endif; ?>
    <br><br>

    Short summary:<br>
    <textarea id="summary" name="summary" rows="2" cols="50" required><?= esc(old('summary', $article['summary'] ?? '')) ?></textarea><br><br>

    Full news details:<br>
    <textarea id="body" name="body" rows="6" cols="50" required><?= esc(old('body', $article['body'] ?? '')) ?></textarea><br><br>

    Image (optional):<br>
    <?php if (!empty($article['image'])): ?>
        <img src="<?= base_url('uploads/' . $article['image']) ?>" class="nt-thumb" alt="Current cover"><br>
    <?php endif; ?>
    <input id="image" type="file" name="image"><br><br>

    <p id="client-form-error" class="nt-hidden"></p>
    <button type="submit">Publish news</button>
</form>
<?= $this->endSection() ?>
