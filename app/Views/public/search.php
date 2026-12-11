<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="nt-news-layout">
    <section class="nt-main-column">
        <h1 class="nt-section-heading h3 mb-3">
            Search Results<?= $searchQuery !== '' ? ' for "' . esc($searchQuery) . '"' : '' ?>
        </h1>

        <?php if ($searchQuery === ''): ?>
            <div class="alert alert-secondary">Enter a keyword to search published articles.</div>
        <?php elseif (empty($articles)): ?>
            <div class="alert alert-info">No published articles matched "<strong><?= esc($searchQuery) ?></strong>".</div>
        <?php else: ?>
            <div class="nt-articles-grid">
                <?php foreach ($articles as $article): ?>
                    <?= view('partials/article_card', ['article' => $article]) ?>
                <?php endforeach; ?>
            </div>
            <div class="mt-4 d-flex justify-content-center">
                <?= $pager->links('news', 'default_full') ?>
            </div>
        <?php endif; ?>
    </section>

    <?= view('partials/sidebar', ['categories' => $categories, 'searchQuery' => $searchQuery]) ?>
</div>
<?= $this->endSection() ?>
