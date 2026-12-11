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
    <title><?= esc($pageTitle ?? 'Tech News') ?> - Tech News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="nt-body" data-base-url="<?= esc(rtrim(base_url(), '/')) ?>">

<header class="nt-header">
    <nav class="navbar navbar-expand-lg container" aria-label="Main navigation">
        <a class="navbar-brand fw-bold text-dark" href="<?= site_url('/') ?>">Tech News</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ci4Nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="ci4Nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link text-dark" href="<?= site_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="<?= site_url('live-feed') ?>">AJAX Feed</a></li>
                <?php if (in_array($userRole, ['reporter', 'editor', 'admin'], true)): ?>
                    <li class="nav-item"><a class="nav-link text-dark fw-bold" href="<?= site_url('admin') ?>">Newsroom</a></li>
                <?php endif; ?>
            </ul>

            <form class="d-flex me-3" action="<?= site_url('search') ?>" method="get">
                <input class="form-control form-control-sm border-dark me-2" type="search" name="q" value="<?= esc($searchQuery ?? '') ?>" placeholder="Search...">
                <button class="btn btn-outline-dark btn-sm" type="submit">Search</button>
            </form>

            <div class="nt-bar">
                <?php if ($userId): ?>
                    <span class="small"><?= esc($userName) ?> (<?= esc($userRole) ?>)</span>
                    <a class="btn btn-outline-dark btn-sm" href="<?= site_url('logout') ?>">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-dark btn-sm" href="<?= site_url('login') ?>">Login</a>
                    <a class="btn btn-dark btn-sm" href="<?= site_url('register') ?>">Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<main class="container my-4">
    <?php foreach (['success', 'info', 'warning', 'error'] as $key): ?>
        <?php if (session()->getFlashdata($key)): ?>
            <div class="alert alert-light border border-dark"><?= esc(session()->getFlashdata($key)) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-light border border-dark">
            <ul class="mb-0">
                <?php foreach ((array)session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="nt-footer">
    <div class="container nt-bar small">
        <span>Tech News &mdash; CodeIgniter 4 &amp; REST API</span>
        <span>
            <a class="text-dark me-3" href="<?= site_url('/') ?>">Home</a>
            <a class="text-dark me-3" href="<?= site_url('live-feed') ?>">AJAX Feed</a>
            <a class="text-dark" href="<?= site_url('api/v1/articles') ?>">API JSON</a>
        </span>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
