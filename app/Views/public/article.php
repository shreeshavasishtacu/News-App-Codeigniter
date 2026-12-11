<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<article class="col-lg-8">
    <p class="small mb-2">
        <a class="text-dark" href="<?= site_url('/') ?>">Home</a> /
        <a class="text-dark" href="<?= site_url('category/' . $article['category_slug']) ?>"><?= esc($article['category_name']) ?></a>
    </p>

    <?php if ($article['status'] !== 'published'): ?>
        <div class="alert alert-light border border-dark">Draft preview (not yet published).</div>
    <?php endif; ?>

    <h1 class="h2 mb-2"><?= esc($article['title']) ?></h1>
    <p class="small mb-3">
        By <?= esc($article['author_name'] ?? 'Newsroom') ?> &bull;
        <?= !empty($article['published_at']) ? esc(date('M j, Y', strtotime($article['published_at']))) : 'Draft' ?>
    </p>

    <?php if (!empty($article['image'])): ?>
        <img src="<?= base_url('uploads/' . $article['image']) ?>" class="img-fluid border border-dark mb-3 nt-preview-img" alt="<?= esc($article['title']) ?>">
    <?php endif; ?>

    <p class="fw-bold"><?= esc($article['summary']) ?></p>
    <p><?= nl2br(esc($article['body'])) ?></p>

    <section id="comments" class="border-top border-dark pt-3 mt-4">
        <h2 class="h5 mb-3">Comments (<?= count($comments) ?>)</h2>

        <?php if (session()->get('user_id')): ?>
            <form method="post" action="<?= site_url('article/' . $article['slug'] . '/comment') ?>" class="mb-4">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label for="c-body" class="form-label small">Add comment as <?= esc(session()->get('user_name')) ?></label>
                    <textarea id="c-body" name="body" rows="2" class="form-control border-dark" required><?= esc(old('body')) ?></textarea>
                </div>
                <button type="submit" class="btn btn-dark btn-sm">Post Comment</button>
            </form>
        <?php else: ?>
            <p class="small"><a class="text-dark" href="<?= site_url('login') ?>">Login</a> to comment.</p>
        <?php endif; ?>

        <?php if (empty($comments)): ?>
            <p class="small">No approved comments yet.</p>
        <?php else: ?>
            <?php foreach ($comments as $c): ?>
                <div class="border border-dark p-2 mb-2">
                    <div class="small fw-bold"><?= esc($c['author_name']) ?> <span class="fw-normal">&bull; <?= esc($c['created_at']) ?></span></div>
                    <p class="mb-0 small"><?= nl2br(esc($c['body'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</article>
<?= $this->endSection() ?>
