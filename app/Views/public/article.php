<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="nt-news-layout">
    <article class="nt-main-column">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('category/' . $article['category_slug']) ?>"><?= esc($article['category_name']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">Article</li>
            </ol>
        </nav>

        <?php if ($article['status'] !== 'published'): ?>
            <div class="alert alert-warning">Draft preview (not yet visible to the public).</div>
        <?php endif; ?>

        <h1 class="nt-article-headline mb-2"><?= esc($article['title']) ?></h1>
        <p class="text-muted small mb-3">
            <span class="badge text-bg-primary me-2"><?= esc($article['category_name']) ?></span>
            By <strong><?= esc($article['author_name'] ?? 'Newsroom') ?></strong>
            &bull;
            <?= !empty($article['published_at']) ? esc(date('F j, Y', strtotime($article['published_at']))) : 'Draft' ?>
        </p>

        <?php if (!empty($article['image'])): ?>
            <img src="<?= base_url('uploads/' . $article['image']) ?>" class="img-fluid rounded mb-4 shadow-sm" alt="<?= esc($article['title']) ?>">
        <?php endif; ?>

        <p class="lead fw-semibold"><?= esc($article['summary']) ?></p>
        <div class="nt-article-body mb-5"><?= nl2br(esc($article['body'])) ?></div>

        <section id="comments" class="border-top pt-4" data-article-slug="<?= esc($article['slug']) ?>">
            <h2 class="h4 mb-3">Comments (<span id="comment-count"><?= count($comments) ?></span>)</h2>

            <?php if (session()->get('user_id')): ?>
                <form method="post" action="<?= site_url('article/' . $article['slug'] . '/comment') ?>" class="card card-body mb-4 shadow-sm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="comment-body" class="form-label">Comment as <strong><?= esc(session()->get('user_name')) ?></strong></label>
                        <textarea id="comment-body" name="body" rows="3" class="form-control" required><?= esc(old('body')) ?></textarea>
                        <div class="form-text">Reader comments appear once approved by an editor.</div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm align-self-start">Post Comment</button>
                </form>
            <?php else: ?>
                <div class="alert alert-light border mb-4">
                    <a href="<?= site_url('login') ?>">Sign in</a> to submit a comment.
                </div>
            <?php endif; ?>

            <div id="comments-list" class="list-group">
                <?php if (empty($comments)): ?>
                    <p class="text-muted mb-0">No approved comments yet.</p>
                <?php else: ?>
                    <?php foreach ($comments as $c): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between mb-1">
                                <strong><?= esc($c['author_name']) ?></strong>
                                <small class="text-muted"><?= esc(date('M j, Y g:i A', strtotime($c['created_at']))) ?></small>
                            </div>
                            <p class="mb-0"><?= nl2br(esc($c['body'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </article>

    <?= view('partials/sidebar', ['categories' => $categories]) ?>
</div>
<?= $this->endSection() ?>
