<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div id="nt-live-app">
    <div class="nt-bar mb-3">
        <h1 class="nt-heading h4 mb-0">Live AJAX Feed (<code>/api/v1</code>)</h1>
        <button class="btn btn-outline-dark btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#apiTokenBox">API Token Test</button>
    </div>

    <div class="collapse mb-3" id="apiTokenBox">
        <div class="nt-box">
            <div class="row g-3">
                <div class="col-md-5">
                    <h2 class="h6 fw-bold">1. Login for Bearer Token</h2>
                    <form id="api-login-form">
                        <input id="api-email" type="email" class="form-control form-control-sm border-dark mb-2" value="editor@newstech.local" required>
                        <input id="api-password" type="password" class="form-control form-control-sm border-dark mb-2" value="Editor@123" required>
                        <button type="submit" class="btn btn-dark btn-sm">Get Token</button>
                        <button type="button" id="api-logout-btn" class="btn btn-outline-dark btn-sm d-none">Revoke</button>
                    </form>
                    <div id="api-auth-status" class="small mt-2">Not authenticated.</div>
                </div>
                <div class="col-md-7">
                    <h2 class="h6 fw-bold">2. Create Article via API</h2>
                    <form id="api-create-form">
                        <input id="api-art-title" type="text" class="form-control form-control-sm border-dark mb-2" placeholder="Title">
                        <select id="api-art-category" class="form-select form-select-sm border-dark mb-2">
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= (int)$c['id'] ?>"><?= esc($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input id="api-art-summary" type="text" class="form-control form-control-sm border-dark mb-2" placeholder="Summary">
                        <textarea id="api-art-body" rows="2" class="form-control form-control-sm border-dark mb-2" placeholder="Body"></textarea>
                        <button type="submit" class="btn btn-dark btn-sm">POST /api/v1/articles</button>
                    </form>
                    <div id="api-create-feedback" class="small mt-2"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="nt-box mb-3 nt-bar">
        <div id="api-category-tabs" class="d-flex flex-wrap gap-1">
            <button type="button" class="btn btn-sm btn-dark active" data-category="">All</button>
            <?php foreach ($categories as $c): ?>
                <button type="button" class="btn btn-sm btn-outline-dark" data-category="<?= esc($c['slug']) ?>"><?= esc($c['name']) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="d-flex gap-1">
            <input id="api-live-search" type="search" class="form-control form-control-sm border-dark" placeholder="Search...">
            <button id="api-search-clear" class="btn btn-outline-dark btn-sm" type="button">Clear</button>
        </div>
    </div>

    <div id="api-loading" class="small mb-2 d-none">Loading...</div>
    <div id="api-error" class="alert alert-light border border-dark d-none"></div>
    <div id="api-empty" class="small d-none">No stories found.</div>

    <div id="api-feed-grid" class="nt-grid"></div>

    <div class="mt-3">
        <button id="api-load-more" class="btn btn-outline-dark btn-sm d-none" type="button">Load more</button>
    </div>
</div>
<?= $this->endSection() ?>
