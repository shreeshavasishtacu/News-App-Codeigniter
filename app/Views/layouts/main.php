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
    <title><?= esc($pageTitle ?? 'Tech News') ?></title>
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="nt-body" data-base-url="<?= esc(rtrim(base_url(), '/')) ?>">

<header>
    <h1>Tech News</h1>
    <p>
        <a href="<?= site_url('/') ?>">Home</a> |
        <a href="<?= site_url('live-feed') ?>">AJAX Feed</a>
        <?php if (in_array($userRole, ['reporter', 'editor', 'admin'], true)): ?>
            | <a href="<?= site_url('admin') ?>">Newsroom (<?= esc($userRole) ?>)</a>
        <?php endif; ?>
        |
        <?php if ($userId): ?>
            Signed in as <?= esc($userName) ?> (<?= esc($userRole) ?>) |
            <a href="<?= site_url('logout') ?>">Logout</a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>">Sign in</a> |
            <a href="<?= site_url('register') ?>">Sign up</a>
        <?php endif; ?>
    </p>
    <form action="<?= site_url('search') ?>" method="get">
        Search: <input type="text" name="q" value="<?= esc($searchQuery ?? '') ?>">
        <button type="submit">Go</button>
    </form>
    <hr>
</header>

<main>
    <?php foreach (['success', 'info', 'warning', 'error'] as $key): ?>
        <?php if (session()->getFlashdata($key)): ?>
            <p><b><?= esc(session()->getFlashdata($key)) ?></b></p>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <ul>
            <?php foreach ((array)session()->getFlashdata('errors') as $err): ?>
                <li><b><?= esc($err) ?></b></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer>
    <hr>
    <p><small>Tech News (CodeIgniter 4 &amp; REST API) | <a href="<?= site_url('/') ?>">Home</a> | <a href="<?= site_url('live-feed') ?>">AJAX Feed</a> | <a href="<?= site_url('api/v1/articles') ?>">API JSON</a></small></p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
