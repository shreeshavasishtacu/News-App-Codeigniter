<?php
$userId   = session()->get('user_id');
$userName = session()->get('user_name');
$userRole = session()->get('user_role');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'NewsTech') ?> | NewsTech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,600;6..72,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="nt-body d-flex flex-column min-vh-100" data-base-url="<?= esc(rtrim(base_url(), '/')) ?>">
<a class="visually-hidden-focusable position-absolute top-0 start-0 p-2 bg-dark text-white" href="#main-content">Skip to content</a>

<header class="nt-header sticky-top">
    <nav class="navbar navbar-expand-lg container" aria-label="Main navigation">
        <a class="navbar-brand nt-brand" href="<?= site_url('/') ?>">NewsTech<span class="nt-brand-dot">.</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ci4Nav" aria-controls="ci4Nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="ci4Nav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('live-feed') ?>">Live API Feed</a></li>
                <?php if (in_array($userRole, ['reporter', 'editor', 'admin'], true)): ?>
                    <li class="nav-item"><a class="nav-link fw-semibold text-primary" href="<?= site_url('admin') ?>">Newsroom</a></li>
                <?php endif; ?>
            </ul>

            <form class="d-flex me-lg-3 my-2 my-lg-0" action="<?= site_url('search') ?>" method="get" role="search">
                <label class="visually-hidden" for="header-search">Search articles</label>
                <input id="header-search" class="form-control form-control-sm me-2" type="search" name="q" value="<?= esc($searchQuery ?? '') ?>" placeholder="Search news...">
                <button class="btn btn-outline-primary btn-sm" type="submit">Search</button>
            </form>

            <div class="nt-auth-actions">
                <?php if ($userId): ?>
                    <span class="nt-user-pill"><?= esc($userName) ?> <span class="badge text-bg-secondary"><?= esc($userRole) ?></span></span>
                    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('logout') ?>">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary btn-sm" href="<?= site_url('login') ?>">Sign in</a>
                    <a class="btn btn-primary btn-sm" href="<?= site_url('register') ?>">Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<main id="main-content" class="container my-4 flex-grow-1">
    <?php foreach (['success' => 'success', 'info' => 'info', 'warning' => 'warning', 'error' => 'danger'] as $key => $bsClass): ?>
        <?php if (session()->getFlashdata($key)): ?>
            <div class="alert alert-<?= $bsClass ?> alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata($key)) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ((array)session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="nt-footer mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <p class="mb-0 small">&copy; <?= date('Y') ?> NewsTech &mdash; ECS303 CodeIgniter 4 MVC &amp; REST API Build</p>
        <div class="small d-flex gap-3">
            <a href="<?= site_url('/') ?>">Home</a>
            <a href="<?= site_url('live-feed') ?>">AJAX API Client</a>
            <a href="<?= site_url('api/v1/articles') ?>" target="_blank" rel="noopener">REST API v1</a>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
