<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if ($article['status'] !== 'published'): ?>
    <p><b>Draft preview (not yet published).</b></p>
<?php endif; ?>

<p><i><?= esc($article['category_name']) ?></i></p>
<h2><?= esc($article['title']) ?></h2>
<p>Published: <?= esc($article['published_at'] ?? 'Draft') ?> | By <?= esc($article['author_name'] ?? 'Newsroom') ?></p>

<?php if (!empty($article['image'])): ?>
    <img src="<?= base_url('uploads/' . $article['image']) ?>" class="nt-hero-img" alt="<?= esc($article['title']) ?>"><br>
<?php endif; ?>

<p><b><?= esc($article['summary']) ?></b></p>
<p><?= nl2br(esc($article['body'])) ?></p>
<p><a href="<?= site_url('/') ?>">Back to news</a></p>

<hr>
<h3 id="comments">Comments (<?= count($comments) ?>)</h3>

<?php if (session()->get('user_id')): ?>
    <form method="post" action="<?= site_url('article/' . $article['slug'] . '/comment') ?>">
        <?= csrf_field() ?>
        Add comment as <?= esc(session()->get('user_name')) ?>:<br>
        <textarea name="body" rows="3" cols="50" required><?= esc(old('body')) ?></textarea><br><br>
        <button type="submit">Post comment</button>
    </form>
<?php else: ?>
    <p><a href="<?= site_url('login') ?>">Sign in</a> to post a comment.</p>
<?php endif; ?>

<?php if (empty($comments)): ?>
    <p>No approved comments yet.</p>
<?php else: ?>
    <?php foreach ($comments as $c): ?>
        <p>
            <b><?= esc($c['author_name']) ?></b> (<?= esc($c['created_at']) ?>):<br>
            <?= nl2br(esc($c['body'])) ?>
        </p>
    <?php endforeach; ?>
<?php endif; ?>
<?= $this->endSection() ?>
