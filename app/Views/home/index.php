<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container position-relative" style="z-index:2;">
        <h1 class="hero-title animate-fadeInUp">
            Free Online <span class="gradient-text">PDF & Image</span> Tools
        </h1>
        <p class="hero-subtitle animate-fadeInUp animate-delay-1">
            Merge, split, rotate, convert, and compress your files quickly. No registration required.
        </p>

        <!-- Search -->
        <div class="hero-search animate-fadeInUp animate-delay-2">
            <i class="bi bi-search search-icon"></i>
            <input type="text" id="toolSearch" placeholder="Search tools... (e.g., merge pdf, compress image)" autocomplete="off">
            <div class="search-results" id="searchResults"></div>
        </div>

        <!-- Popular Tags -->
        <div class="popular-tags animate-fadeInUp animate-delay-3">
            <span class="text-muted me-2" style="font-size:0.85rem;">Popular:</span>
            <?php if (!empty($random_tools)): ?>
                <?php foreach ($random_tools as $rt): ?>
                <a href="<?= base_url($rt['slug']) ?>" class="popular-tag">
                    <i class="bi <?= esc($rt['icon']) ?>"></i>
                    <?= esc($rt['name']) ?>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- All Tools Section -->
<section class="section" id="tools">
    <div class="container">
        <h2 class="section-title" data-animate>All Tools</h2>
        <p class="section-subtitle" data-animate>Choose a tool to get started — all free, no sign-up needed.</p>

        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
            <div class="mb-5" data-animate>
                <h3 class="mb-3" style="font-size:1.3rem;">
                    <i class="bi <?= esc($cat['icon'] ?? 'bi-folder') ?> me-2" style="color:var(--primary);"></i>
                    <?= esc($cat['name']) ?>
                </h3>
                <div class="row g-3">
                    <?php if (!empty($cat['tools'])): ?>
                        <?php foreach ($cat['tools'] as $tool): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <a href="<?= base_url($tool['slug']) ?>" class="text-decoration-none">
                                <div class="tool-card">
                                    <div class="tool-card-icon">
                                        <i class="bi <?= esc($tool['icon']) ?>"></i>
                                    </div>
                                    <h4 class="tool-card-title"><?= esc($tool['name']) ?></h4>
                                    <p class="tool-card-desc"><?= esc($tool['short_description']) ?></p>
                                    <span class="tool-card-link">Use Tool <i class="bi bi-arrow-right"></i></span>
                                </div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section" style="background: var(--bg-surface);">
    <div class="container">
        <h2 class="section-title" data-animate>Why Choose Toolvio?</h2>
        <p class="section-subtitle" data-animate>Built for simplicity, speed, and security.</p>

        <div class="row g-4">
            <div class="col-lg col-md-4 col-sm-6" data-animate>
                <div class="feature-card">
                    <div class="feature-icon icon-primary"><i class="bi bi-gift"></i></div>
                    <h5>100% Free</h5>
                    <p>All tools are completely free to use with no hidden charges or premium walls.</p>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6" data-animate>
                <div class="feature-card">
                    <div class="feature-icon icon-accent"><i class="bi bi-shield-lock"></i></div>
                    <h5>Secure Processing</h5>
                    <p>Files are processed securely and automatically deleted after 30 minutes.</p>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6" data-animate>
                <div class="feature-card">
                    <div class="feature-icon icon-warning"><i class="bi bi-lightning-charge"></i></div>
                    <h5>Fast Conversion</h5>
                    <p>Lightning-fast processing engine delivers results in seconds.</p>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6" data-animate>
                <div class="feature-card">
                    <div class="feature-icon icon-danger"><i class="bi bi-person-x"></i></div>
                    <h5>No Registration</h5>
                    <p>Start using tools instantly — no account, no email, no hassle.</p>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6" data-animate>
                <div class="feature-card">
                    <div class="feature-icon icon-info"><i class="bi bi-phone"></i></div>
                    <h5>Mobile Friendly</h5>
                    <p>Works perfectly on smartphones, tablets, and desktop computers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="section">
    <div class="container">
        <h2 class="section-title" data-animate>How It Works</h2>
        <p class="section-subtitle" data-animate>Three simple steps to process your files.</p>

        <div class="steps-section" data-animate>
            <div class="row">
                <div class="col-md-4">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <h5>Upload Your File</h5>
                        <p>Select or drag & drop your file into the upload area.</p>
                        <span class="step-connector"><i class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <h5>Process Your File</h5>
                        <p>Choose your options and click the process button.</p>
                        <span class="step-connector"><i class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <h5>Download Result</h5>
                        <p>Your processed file is ready to download instantly.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section faq-section" style="background: var(--bg-surface);">
    <div class="container">
        <h2 class="section-title" data-animate>Frequently Asked Questions</h2>
        <p class="section-subtitle" data-animate>Got questions? We've got answers.</p>

        <div class="row justify-content-center">
            <div class="col-lg-8" data-animate>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Is it safe to process my files online?
                            </button>
                        </h3>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, absolutely. All uploaded files are processed securely on our servers and automatically deleted after 30 minutes. We do not store, share, or view your files. Your privacy is our priority.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What is the maximum file size I can upload?
                            </button>
                        </h3>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The default maximum file size is 10 MB per file. Some tools may allow larger files. The specific limit is displayed on each tool page.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How long are processed files stored?
                            </button>
                        </h3>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Processed files are stored temporarily for 30 minutes. After that, they are permanently deleted from our servers. Please make sure to download your files before they expire.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                What file formats are supported?
                            </button>
                        </h3>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We support PDF files for PDF tools and common image formats (JPG, JPEG, PNG, WebP) for image tools. Each tool page specifies the supported formats.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Do I need to create an account?
                            </button>
                        </h3>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No. All tools are available without registration. Simply open the tool, upload your file, and get your result. It's that simple.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Is Toolvio really free?
                            </button>
                        </h3>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! All tools on Toolvio are 100% free to use. There are no hidden charges, no premium tiers required, and no usage limits for basic operations.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tools data for search -->
<script>
var toolsData = <?= json_encode($all_tools ?? []) ?>;
</script>

<?= $this->endSection() ?>
