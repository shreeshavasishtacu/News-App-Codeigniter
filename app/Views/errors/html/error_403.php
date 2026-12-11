<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden | NewsTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<main class="container text-center">
    <div class="card shadow-sm mx-auto p-4" style="max-width: 500px;">
        <h1 class="h2 text-danger mb-2">403 &mdash; Forbidden</h1>
        <p class="text-secondary mb-4"><?= esc($message ?? 'You do not have permission to access this page.') ?></p>
        <a class="btn btn-primary" href="<?= site_url('/') ?>">Return to Home</a>
    </div>
</main>
</body>
</html>
