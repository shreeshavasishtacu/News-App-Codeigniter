<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="nt-layout">
    <section>
        <h1 class="nt-heading h4"><?= esc($heading) ?></h1>

        <?php if (empty($articles)): ?>
            <p class="mt-3">No published articles found.</p>
        <?php else: ?>
            <div class="nt-grid mt-3">
                <?php foreach ($articles as $a): ?>
                    <article class="nt-card">
                        <?php if (!empty($a['image'])): ?>
                            <img src="<?= base_url('uploads/' . $a['image']) ?>" class="nt-card-img" alt="<?= esc($a['title']) ?>">
                        <?php endif; ?>
                        <div class="nt-card-body">
                            <div class="nt-bar small mb-1">
                                <a class="text-dark text-uppercase" href="<?= site_url('category/' . $a['category_slug']) ?>"><?= esc($a['category_name']) ?></a>
                                <span><?= !empty($a['published_at']) ? esc(date('M j, Y', strtotime($a['published_at']))) : '' ?></span>
                            </div>
                            <h2 class="h5 mb-2"><a class="text-dark text-decoration-none" href="<?= site_url('article/' . $a['slug']) ?>"><?= esc($a['title']) ?></a></h2>
                            <p class="small mb-3"><?= esc($a['summary']) ?></p>
                            <div class="nt-card-foot">
                                <span class="small">By <?= esc($a['author_name'] ?? 'Newsroom') ?></span>
                                <a class="btn btn-outline-dark btn-sm" href="<?= site_url('article/' . $a['slug']) ?>">Read more</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($pager)): ?>
                <div class="mt-4"><?= $pager->links('news', 'default_full') ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <aside class="nt-sidebar">
        <div class="nt-box">
            <h2 class="h6 fw-bold border-bottom border-dark pb-2 mb-2">Categories</h2>
            <ul class="list-unstyled mb-0">
                <?php foreach ($categories as $c): ?>
                    <li class="nt-bar py-1 border-bottom">
                        <a class="text-dark" href="<?= site_url('category/' . $c['slug']) ?>"><?= esc($c['name']) ?></a>
                        <span><?= (int)$c['article_count'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="nt-box mt-3">
            <h2 class="h6 fw-bold mb-1">AJAX Feed</h2>
            <p class="small mb-2">Load, filter and search via <code>/api/v1</code>.</p>
            <a class="btn btn-dark btn-sm w-100" href="<?= site_url('live-feed') ?>">Open Live Feed</a>
        </div>
    </aside>
</div>
<?= $this->endSection() ?>
