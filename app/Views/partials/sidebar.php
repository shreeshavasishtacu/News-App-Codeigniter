<aside class="nt-sidebar" aria-label="Sidebar">
    <div class="card nt-widget mb-4">
        <div class="card-header bg-white fw-semibold">Quick Search</div>
        <div class="card-body">
            <form action="<?= site_url('search') ?>" method="get">
                <div class="input-group">
                    <label class="visually-hidden" for="sidebar-q">Search news</label>
                    <input id="sidebar-q" class="form-control" type="search" name="q" value="<?= esc($searchQuery ?? '') ?>" placeholder="Keyword..." required>
                    <button class="btn btn-primary" type="submit">Go</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card nt-widget mb-4">
        <div class="card-header bg-white fw-semibold">Categories</div>
        <ul class="list-group list-group-flush">
            <?php foreach (($categories ?? []) as $cat): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <a class="text-decoration-none" href="<?= site_url('category/' . $cat['slug']) ?>">
                        <?= esc($cat['name']) ?>
                    </a>
                    <span class="badge rounded-pill text-bg-secondary"><?= (int)$cat['article_count'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="card nt-widget nt-api-callout">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-2">Interactive AJAX Feed</h2>
            <p class="small text-secondary mb-3">Browse stories, filter categories, and load more articles dynamically via jQuery + <code>/api/v1</code>.</p>
            <a class="btn btn-primary btn-sm w-100" href="<?= site_url('live-feed') ?>">Open Live API Feed</a>
        </div>
    </div>
</aside>
