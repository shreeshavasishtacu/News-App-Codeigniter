<?php
$userId   = session()->get('user_id');
$userName = session()->get('user_name');
$userRole = session()->get('user_role');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= esc($pageTitle ?? 'Tech News') ?></title>
</head>
<body>

<h1>Tech News</h1>
<p>
    <a href="<?= site_url('/') ?>">Home</a>
    <?php if (in_array($userRole, ['reporter', 'editor', 'admin'], true)): ?>
        | <a href="<?= site_url('admin') ?>">Newsroom (<?= esc($userRole) ?>)</a>
    <?php endif; ?>
    |
    <?php if ($userId): ?>
        Welcome, <?= esc($userName) ?> (<?= esc($userRole) ?>) |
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

<hr>
<p><small>Tech News (CodeIgniter 4)</small></p>
</body>
</html>
