<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="nt-news-layout">
    <section class="nt-main-column">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="nt-section-heading h3 mb-0">Latest Technology News</h1>
            <a class="btn btn-outline-primary btn-sm" href="<?= site_url('live-feed') ?>">Try AJAX Feed</a>
        </div>

        <?php if (empty($articles)): ?>
            <div class="alert alert-info">No published articles available yet.</div>
        <?php else: ?>
            <div class="nt-articles-grid">
                <?php foreach ($articles as $idx => $article): ?>
                    <div class="<?= $idx === 0 ? 'nt-lead-story' : '' ?>">
                        <?= view('partials/article_card', ['article' => $article]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4 d-flex justify-content-center">
                <?= $pager->links('news', 'default_full') ?>
            </div>
        <?php endif; ?>
    </section>

    <?= view('partials/sidebar', ['categories' => $categories]) ?>
</div>
<?= $this->endSection() ?>
