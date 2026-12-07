<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/breadcrumb') ?>

<?php
$allowedExtList = array_map('trim', explode(',', $tool['allowed_extensions'] ?? ''));
$acceptAttr = implode(',', array_map(static fn($e) => '.' . $e, $allowedExtList));
?>

<section class="section" style="padding-top: 1.5rem;">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Tool Header -->
                <div class="mb-4">
                    <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">
                        <i class="bi <?= esc($tool['icon'] ?? 'bi-tools') ?> me-2" style="color: var(--primary);"></i>
                        <?= esc($tool['name']) ?>
                    </h1>
                    <p style="font-size: 1.05rem; color: var(--text-secondary);"><?= esc($tool['short_description']) ?></p>
                </div>

                <!-- Upload Area -->
                <div class="upload-area" id="uploadArea">
                    <input type="file" id="fileInput" 
                        <?= ($tool['max_files'] ?? 1) > 1 ? 'multiple' : '' ?>
                        accept="<?= esc($acceptAttr) ?>"
                        style="display:none;">
                    
                    <i class="bi bi-cloud-arrow-up upload-icon"></i>
                    <h4>Drag & drop your files here</h4>
                    <p>or click to browse • Max <?= esc($tool['max_file_size_mb'] ?? 10) ?> MB per file
                        <?php if (($tool['max_files'] ?? 1) > 1): ?>
                        • Up to <?= esc($tool['max_files']) ?> files
                        <?php endif; ?>
                    </p>
                    <p style="font-size: 0.82rem; color: var(--text-muted);">
                        Supported: <?= strtoupper(implode(', ', $allowedExtList)) ?>
                    </p>
                    <span class="browse-btn">Browse Files</span>
                </div>

                <!-- File List -->
                <ul class="file-list" id="fileList" style="display: none;"></ul>

                <!-- Tool Options (injected per tool) -->
                <?php if (!empty($tool_options_view)): ?>
                <div class="tool-options" id="toolOptions">
                    <h5 class="mb-3" style="font-size: 1rem;"><i class="bi bi-gear me-2"></i>Options</h5>
                    <form id="toolOptionsForm">
                        <?= $tool_options_view ?>
                    </form>
                </div>
                <?php endif; ?>

                <!-- Captcha Security Verification -->
                <div class="content-section p-3 my-3 text-center" id="captchaSection" style="display: none; max-width: 420px; margin-left: auto; margin-right: auto; background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-md);">
                    <label for="toolCaptcha" class="form-label mb-2" style="font-size: 0.9rem; color: var(--text-secondary); font-weight: 500;">
                        <i class="bi bi-shield-check me-1" style="color: var(--primary-light);"></i>Security Check *
                    </label>
                    <div class="input-group">
                        <span class="input-group-text border-secondary" id="captchaQuestion" style="background: var(--bg-card); color: var(--text-primary); font-weight: 700; border-color: rgba(255,255,255,0.15) !important;">
                            <?= esc($captcha_question ?? '1 + 1') ?> = ?
                        </span>
                        <input type="number" class="form-control text-center" id="toolCaptcha" placeholder="Enter answer" required style="font-weight: 700; font-size: 1.1rem; border-color: rgba(255,255,255,0.15) !important;">
                    </div>
                </div>

                <!-- Process Button -->
                <div class="text-center my-3">
                    <button class="btn btn-primary-custom btn-lg" id="processBtn" style="display: none;">
                        <i class="bi bi-play-circle me-2"></i><?= esc($tool['name']) ?>
                    </button>
                </div>

                <!-- Processing Area -->
                <div class="processing-area" id="processingArea">
                    <div class="processing-spinner"></div>
                    <div class="status-text">Processing your files...</div>
                    <div class="progress-bar-custom">
                        <div class="progress-fill"></div>
                    </div>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 1rem;">Please do not close this page.</p>
                </div>

                <!-- Download Area -->
                <div class="download-area" id="downloadArea">
                    <i class="bi bi-check-circle-fill success-icon"></i>
                    <h4>Processing Complete!</h4>
                    <p class="text-muted mb-3">Your file is ready to download.</p>
                    <a href="#" class="btn btn-accent btn-lg download-link" download>
                        <i class="bi bi-download me-2"></i>Download Result
                    </a>
                    <div class="mt-3">
                        <button class="btn btn-outline-custom btn-sm" onclick="ToolUploader.reset()">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Process Another File
                        </button>
                    </div>
                </div>

                <!-- Description -->
                <?php if (!empty($tool['description'])): ?>
                <div class="content-section mt-4">
                    <h2>About <?= esc($tool['name']) ?></h2>
                    <p><?= $tool['description'] ?></p>
                </div>
                <?php endif; ?>

                <!-- How to Use -->
                <?php if (!empty($tool['how_to_use'])): ?>
                <div class="content-section">
                    <h2><i class="bi bi-journal-text me-2" style="color: var(--primary);"></i>How to Use</h2>
                    <?= $tool['how_to_use'] ?>
                </div>
                <?php endif; ?>

                <!-- FAQ -->
                <?php
                $faqs = [];
                if (!empty($tool['faq_json'])) {
                    $faqs = is_string($tool['faq_json']) ? json_decode($tool['faq_json'], true) : $tool['faq_json'];
                }
                ?>
                <?php if (!empty($faqs)): ?>
                <div class="content-section faq-section">
                    <h2><i class="bi bi-question-circle me-2" style="color: var(--primary);"></i>FAQ</h2>
                    <div class="accordion" id="toolFaqAccordion">
                        <?php foreach ($faqs as $idx => $faq): ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#toolFaq<?= $idx ?>">
                                    <?= esc($faq['q']) ?>
                                </button>
                            </h3>
                            <div id="toolFaq<?= $idx ?>" class="accordion-collapse collapse" data-bs-parent="#toolFaqAccordion">
                                <div class="accordion-body"><?= esc($faq['a']) ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Related Tools -->
                <?php if (!empty($related_tools)): ?>
                <div class="content-section">
                    <h3 style="font-size: 1.1rem;"><i class="bi bi-grid me-2" style="color: var(--primary);"></i>Related Tools</h3>
                    <ul class="related-tools">
                        <?php foreach ($related_tools as $rt): ?>
                        <li>
                            <a href="<?= base_url($rt['slug']) ?>" class="related-tool-item">
                                <i class="bi <?= esc($rt['icon']) ?>"></i>
                                <span><?= esc($rt['name']) ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Info Box -->
                <div class="content-section">
                    <h3 style="font-size: 1.1rem;"><i class="bi bi-shield-check me-2" style="color: var(--accent);"></i>Secure & Private</h3>
                    <p style="font-size: 0.88rem;">All files are processed securely and automatically deleted after 30 minutes. We never store or share your files.</p>
                </div>

                <div class="content-section">
                    <h3 style="font-size: 1.1rem;"><i class="bi bi-lightning-charge me-2" style="color: #FFC107;"></i>Fast Processing</h3>
                    <p style="font-size: 0.88rem;">Our tools process your files quickly so you can get back to what matters.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tool JS -->
<script src="<?= base_url('assets/js/tools.js') ?>"></script>
<script>
    ToolUploader.init({
        slug: '<?= esc($tool['slug']) ?>',
        maxFiles: <?= (int) ($tool['max_files'] ?? 1) ?>,
        maxFileSizeMb: <?= (int) ($tool['max_file_size_mb'] ?? 10) ?>,
        allowedExtensions: '<?= esc($tool['allowed_extensions'] ?? '') ?>'
    });
</script>

<?= $this->endSection() ?>
