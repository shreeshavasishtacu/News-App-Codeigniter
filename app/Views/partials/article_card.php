<article class="nt-article-card card h-100">
    <?php if (!empty($article['image'])): ?>
        <img src="<?= base_url('uploads/' . $article['image']) ?>" class="card-img-top nt-card-img" alt="<?= esc($article['title']) ?>">
    <?php endif; ?>
    <div class="card-body d-flex flex-column">
        <div class="nt-card-meta">
            <a class="nt-cat-badge" href="<?= site_url('category/' . $article['category_slug']) ?>">
                <?= esc($article['category_name']) ?>
            </a>
            <span class="nt-date">
                <?= !empty($article['published_at']) ? esc(date('M j, Y', strtotime($article['published_at']))) : 'Draft' ?>
            </span>
        </div>
        <h3 class="nt-card-title h5">
            <a href="<?= site_url('article/' . $article['slug']) ?>">
                <?= esc($article['title']) ?>
            </a>
        </h3>
        <p class="nt-card-summary flex-grow-1"><?= esc($article['summary']) ?></p>
        <div class="nt-card-footer">
            <span class="small text-muted">By <?= esc($article['author_name'] ?? 'Newsroom') ?></span>
            <a class="btn btn-outline-primary btn-sm" href="<?= site_url('article/' . $article['slug']) ?>">Read more</a>
        </div>
    </div>
</article>
