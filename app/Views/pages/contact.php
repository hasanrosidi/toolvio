<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= $this->include('partials/breadcrumb') ?>

<section class="section" style="padding-top: 1.5rem;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 style="font-size: 2.2rem; margin-bottom: 1.5rem; color: #FFFFFF; font-weight: 700;"><?= esc($page['title'] ?? 'Contact Us') ?></h1>

                <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-custom alert-success-custom alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-custom alert-error-custom">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="content-section">
                    <div class="article-body mb-4">
                        <?= $page['content'] ?? '' ?>
                    </div>

                    <form action="<?= base_url('contact/send') ?>" method="post" class="contact-form">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Your Name *</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= old('name') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" value="<?= old('subject') ?>">
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="6" required><?= old('message') ?></textarea>
                        </div>

                        <!-- Anti-Bot Math Captcha -->
                        <div class="row align-items-center mb-4">
                            <div class="col-md-6">
                                <label for="captcha" class="form-label">Security Check *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-surface border-secondary text-primary font-weight-bold" style="background: var(--bg-surface); border-color: rgba(255,255,255,0.15); color: var(--primary-light);">
                                        <i class="bi bi-shield-check me-2"></i><?= esc($captcha_question ?? '1 + 1') ?> = ?
                                    </span>
                                    <input type="number" class="form-control" id="captcha" name="captcha" placeholder="Enter answer" required>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-send me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
