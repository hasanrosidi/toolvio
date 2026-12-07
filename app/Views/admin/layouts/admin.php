<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($meta_title ?? 'Admin Dashboard') ?> | Toolvio Admin</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

    <!-- Admin Sidebar -->
    <aside class="admin-sidebar">
        <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-brand">
            <i class="bi bi-tools me-2"></i>Toolvio Admin
        </a>

        <div class="nav-label">Main Navigation</div>
        <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link <?= (uri_string() === 'admin/dashboard') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?= base_url('admin/analytics') ?>" class="sidebar-link <?= (str_contains(uri_string(), 'admin/analytics')) ? 'active' : '' ?>">
            <i class="bi bi-graph-up-arrow"></i> Analytics System
        </a>
        <a href="<?= base_url('admin/tools') ?>" class="sidebar-link <?= (str_contains(uri_string(), 'admin/tools')) ? 'active' : '' ?>">
            <i class="bi bi-tools"></i> Tools Management
        </a>
        <a href="<?= base_url('admin/articles') ?>" class="sidebar-link <?= (str_contains(uri_string(), 'admin/articles')) ? 'active' : '' ?>">
            <i class="bi bi-journal-text"></i> Blog Articles
        </a>
        <a href="<?= base_url('admin/pages') ?>" class="sidebar-link <?= (str_contains(uri_string(), 'admin/pages')) ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text"></i> Static Pages
        </a>
        <a href="<?= base_url('admin/conversion-jobs') ?>" class="sidebar-link <?= (str_contains(uri_string(), 'admin/conversion-jobs')) ? 'active' : '' ?>">
            <i class="bi bi-gear-wide-connected"></i> Conversion Jobs
        </a>
        <a href="<?= base_url('admin/contact-messages') ?>" class="sidebar-link <?= (str_contains(uri_string(), 'admin/contact-messages')) ? 'active' : '' ?>">
            <i class="bi bi-envelope"></i> Contact Messages
        </a>

        <div class="nav-label mt-3">System</div>
        <a href="<?= base_url('admin/settings') ?>" class="sidebar-link <?= (uri_string() === 'admin/settings') ? 'active' : '' ?>">
            <i class="bi bi-sliders"></i> Settings
        </a>
        <a href="<?= base_url('admin/cron/run') ?>" class="sidebar-link" title="Manually trigger Cron Job execution">
            <i class="bi bi-clock-history"></i> Run Cron Job
        </a>
        <a href="<?= base_url() ?>" target="_blank" class="sidebar-link">
            <i class="bi bi-box-arrow-up-right"></i> View Website
        </a>

        <div class="mt-4 px-3">
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-outline-danger btn-sm w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Admin Content -->
    <main class="admin-content">
        <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-custom alert-success-custom alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-custom alert-error-custom alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
