<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div id="nt-live-app" class="nt-live-app">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="nt-section-heading h3 mb-1">Live REST API News Feed</h1>
            <p class="text-muted small mb-0">Powered by jQuery AJAX consuming <code>/api/v1/articles</code>, <code>/api/v1/categories</code>, and Bearer token auth.</p>
        </div>
        <button class="btn btn-outline-dark btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#apiAuthPanel" aria-expanded="false">
            API Token Console
        </button>
    </div>

    <div class="collapse mb-4" id="apiAuthPanel">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-5">
                        <h2 class="h6 fw-bold">1. Obtain Bearer Token (<code>POST /api/v1/auth/login</code>)</h2>
                        <form id="api-login-form" class="mt-2">
                            <div class="mb-2">
                                <label for="api-email" class="form-label small">Email</label>
                                <input id="api-email" type="email" class="form-control form-control-sm" value="editor@newstech.local" required>
                            </div>
                            <div class="mb-2">
                                <label for="api-password" class="form-label small">Password</label>
                                <input id="api-password" type="password" class="form-control form-control-sm" value="Editor@123" required>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm">Get API Token</button>
                                <button type="button" id="api-logout-btn" class="btn btn-outline-secondary btn-sm d-none">Revoke Token</button>
                            </div>
                        </form>
                        <div id="api-auth-status" class="small mt-2 text-muted">Not authenticated with API token.</div>
                    </div>

                    <div class="col-md-7">
                        <h2 class="h6 fw-bold">2. Protected Create Article (<code>POST /api/v1/articles</code>)</h2>
                        <form id="api-create-form" class="mt-2">
                            <div class="row g-2 mb-2">
                                <div class="col-md-7">
                                    <input id="api-art-title" type="text" class="form-control form-control-sm" placeholder="Article title">
                                </div>
                                <div class="col-md-5">
                                    <select id="api-art-category" class="form-select form-select-sm">
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= (int)$cat['id'] ?>"><?= esc($cat['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2">
                                <input id="api-art-summary" type="text" class="form-control form-control-sm" placeholder="Short summary">
                            </div>
                            <div class="mb-2">
                                <textarea id="api-art-body" rows="2" class="form-control form-control-sm" placeholder="Article body..."></textarea>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <select id="api-art-status" class="form-select form-select-sm w-auto">
                                    <option value="published">Published</option>
                                    <option value="draft">Draft</option>
                                </select>
                                <button type="submit" class="btn btn-success btn-sm">Publish via API</button>
                            </div>
                        </form>
                        <div id="api-create-feedback" class="small mt-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="btn-group flex-wrap" id="api-category-tabs" role="group" aria-label="Filter by category">
                <button type="button" class="btn btn-sm btn-primary active" data-category="">All</button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-category="<?= esc($cat['slug']) ?>">
                        <?= esc($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="input-group input-group-sm nt-live-search-wrap">
                <label class="visually-hidden" for="api-live-search">Live search</label>
                <input id="api-live-search" type="search" class="form-control" placeholder="Live search stories...">
                <button id="api-search-clear" class="btn btn-outline-secondary" type="button">Clear</button>
            </div>
        </div>
    </div>

    <div id="api-loading" class="alert alert-light border text-center d-none">
        <div class="spinner-border spinner-border-sm text-primary me-2" role="status" aria-hidden="true"></div>
        Loading stories from <code>/api/v1/articles</code>...
    </div>
    <div id="api-error" class="alert alert-danger d-none" role="alert"></div>
    <div id="api-empty" class="alert alert-info d-none">No stories matched your filter.</div>

    <div id="api-feed-grid" class="nt-articles-grid"></div>

    <div class="text-center mt-4">
        <button id="api-load-more" class="btn btn-outline-primary d-none" type="button">Load More Stories</button>
    </div>
</div>
<?= $this->endSection() ?>
