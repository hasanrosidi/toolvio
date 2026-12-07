<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/breadcrumb') ?>

<section class="section" style="padding-top: 1.5rem;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="content-section" style="padding: 2.2rem;">
                    <div class="small mb-3" style="color: #94A3B8; font-size: 0.95rem;">
                        <i class="bi bi-calendar-event me-1"></i>
                        <?= date('F d, Y', strtotime($article['published_at'] ?? $article['created_at'])) ?>
                        • <i class="bi bi-eye me-1 ms-2"></i> <?= number_format($article['view_count']) ?> views
                    </div>

                    <h1 style="font-size: 2.3rem; margin-bottom: 1.8rem; line-height: 1.35; color: #FFFFFF; font-weight: 700;">
                        <?= esc($article['title']) ?>
                    </h1>

                    <div class="article-body">
                        <?= $article['content'] ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <?php if (!empty($recent_articles)): ?>
                <div class="content-section mb-4">
                    <h3 style="font-size: 1.2rem; color: #FFFFFF;" class="mb-3">Recent Articles</h3>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($recent_articles as $ra): ?>
                        <li class="mb-3 pb-2 border-bottom border-secondary">
                            <a href="<?= base_url('blog/' . $ra['slug']) ?>" class="text-decoration-none text-white hover-primary font-weight-500" style="font-size: 1rem; line-height: 1.4;">
                                <?= esc($ra['title']) ?>
                            </a>
                            <div class="small mt-1" style="color: #94A3B8;"><?= date('M d, Y', strtotime($ra['published_at'] ?? $ra['created_at'])) ?></div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="content-section text-center">
                    <h3 style="font-size: 1.2rem; color: #FFFFFF;" class="mb-2">Try Toolvio Tools</h3>
                    <p class="small mb-3" style="color: #CBD5E1;">Fast, free, and secure online PDF & image processing.</p>
                    <a href="<?= base_url() ?>" class="btn btn-primary-custom btn-sm w-100">Explore Tools</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
