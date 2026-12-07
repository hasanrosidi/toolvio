<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/breadcrumb') ?>

<section class="section" style="padding-top: 1.5rem;">
    <div class="container">
        <!-- Title & Subtitle -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h1 style="font-size: 2.3rem; margin-bottom: 0.6rem; color: #FFFFFF;">Toolvio Blog</h1>
                <p style="color: #CBD5E1; font-size: 1.1rem;">Guides, tutorials, and tips for working with PDF documents, image files, and text utilities.</p>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 col-md-9">
                <form action="<?= base_url('blog') ?>" method="get" class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-dark text-muted border-secondary" style="border-radius: 10px 0 0 10px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control bg-dark text-white border-secondary py-2" placeholder="Search guides & tutorials (e.g. compress, protect, watermark)..." style="font-size: 0.95rem;">
                        <button type="submit" class="btn btn-primary-custom px-4" style="border-radius: 0 10px 10px 0;">Search</button>
                    </div>
                    <?php if (!empty($search)): ?>
                    <a href="<?= base_url('blog') ?>" class="btn btn-outline-custom d-flex align-items-center" title="Clear Search">
                        <i class="bi bi-x-lg me-1"></i>Clear
                    </a>
                    <?php endif; ?>
                </form>
                <?php if (!empty($search)): ?>
                <div class="text-center mt-2 small text-muted">
                    Found <strong><?= number_format($totalArticles) ?></strong> result(s) for "<strong><?= esc($search) ?></strong>"
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Articles Grid -->
        <div class="row g-4 justify-content-center mb-5">
            <?php if (empty($articles)): ?>
            <div class="col-lg-8">
                <div class="content-section text-center py-5">
                    <i class="bi bi-journal-x display-4 text-muted mb-3 d-block"></i>
                    <h4>No articles found</h4>
                    <p class="text-muted">We couldn't find any articles matching your search query. Try searching with different keywords or browse all guides.</p>
                    <a href="<?= base_url('blog') ?>" class="btn btn-primary-custom btn-sm mt-2">Browse All Guides</a>
                </div>
            </div>
            <?php else: ?>
                <?php foreach ($articles as $article): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="content-section h-100 d-flex flex-column">
                        <?php if (!empty($article['featured_image'])): ?>
                        <img src="<?= esc($article['featured_image']) ?>" alt="<?= esc($article['title']) ?>" class="img-fluid rounded mb-3">
                        <?php endif; ?>

                        <div class="small mb-2" style="color: #94A3B8;">
                            <i class="bi bi-calendar-event me-1"></i>
                            <?= date('M d, Y', strtotime($article['published_at'] ?? $article['created_at'])) ?>
                        </div>

                        <h3 class="blog-card-title mb-2" style="font-size: 1.15rem; line-height: 1.4;">
                            <a href="<?= base_url('blog/' . $article['slug']) ?>" class="text-decoration-none text-white hover-primary">
                                <?= esc($article['title']) ?>
                            </a>
                        </h3>

                        <p class="blog-card-excerpt flex-grow-1 mb-3" style="color: #CBD5E1; font-size: 0.92rem; line-height: 1.6;"><?= esc($article['excerpt']) ?></p>

                        <a href="<?= base_url('blog/' . $article['slug']) ?>" class="tool-card-link mt-2" style="font-size: 0.95rem;">
                            Read Article <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Pagination Controls -->
        <?php if ($totalPages > 1): ?>
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Blog pagination">
                <ul class="pagination pagination-custom gap-1">
                    <!-- Previous -->
                    <?php if ($currentPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= base_url('blog?page=' . ($currentPage - 1) . (!empty($search) ? '&q=' . urlencode($search) : '')) ?>">
                                <i class="bi bi-chevron-left"></i> Previous
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i> Previous</span></li>
                    <?php endif; ?>

                    <!-- Page Numbers -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i === $currentPage) ? 'active' : '' ?>">
                            <a class="page-link" href="<?= base_url('blog?page=' . $i . (!empty($search) ? '&q=' . urlencode($search) : '')) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <!-- Next -->
                    <?php if ($currentPage < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= base_url('blog?page=' . ($currentPage + 1) . (!empty($search) ? '&q=' . urlencode($search) : '')) ?>">
                                Next <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled"><span class="page-link">Next <i class="bi bi-chevron-right"></i></span></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
