<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<p><b>Categories:</b>
    <?php foreach ($categories as $i => $c): ?>
        <?= $i > 0 ? ' | ' : '' ?><a href="<?= site_url('category/' . $c['slug']) ?>"><?= esc($c['name']) ?> (<?= (int)$c['article_count'] ?>)</a>
    <?php endforeach; ?>
</p>
<hr>

<h2><?= esc($heading) ?></h2>

<?php if (empty($articles)): ?>
    <p>No published articles found.</p>
<?php else: ?>
    <?php foreach ($articles as $a): ?>
        <p><i><?= esc($a['category_name']) ?></i></p>
        <?php if (!empty($a['image'])): ?>
            <img src="<?= base_url('uploads/' . $a['image']) ?>" width="250" alt=""><br>
        <?php endif; ?>
        <h3><?= esc($a['title']) ?></h3>
        <p><?= esc($a['summary']) ?></p>
        <p><a href="<?= site_url('article/' . $a['slug']) ?>">Read more</a></p>
        <hr>
    <?php endforeach; ?>

    <?php if (!empty($pager)): ?>
        <p><?= $pager->links('news', 'default_full') ?></p>
    <?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>
