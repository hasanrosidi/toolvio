<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title><?= esc($meta_title ?? 'Free Online PDF & Image Tools') ?> | Toolvio</title>
    <meta name="description" content="<?= esc($meta_description ?? 'Free online PDF and image tools. Merge, split, rotate, convert, and compress your files quickly. No registration required.') ?>">
    <meta name="robots" content="index, follow">
    <?php if (!empty($canonical_url)): ?>
    <link rel="canonical" href="<?= esc($canonical_url) ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= esc($meta_title ?? 'Toolvio - Free Online PDF & Image Tools') ?>">
    <meta property="og:description" content="<?= esc($meta_description ?? 'Free online PDF and image tools.') ?>">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:site_name" content="Toolvio">

    <!-- CSRF -->
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-hash" content="<?= csrf_hash() ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

    <?php if (!empty($extra_css)): ?>
    <?= $extra_css ?>
    <?php endif; ?>

    <!-- Structured Data -->
    <?php if (!empty($structured_data)): ?>
    <script type="application/ld+json"><?= $structured_data ?></script>
    <?php endif; ?>
</head>
<body>

    <?= $this->include('partials/header') ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>
    <?= $this->include('partials/cookie_consent') ?>

    <!-- Site URL for JS -->
    <script>var siteUrl = '<?= rtrim(base_url(), '/') . '/' ?>';</script>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom & Analytics JS -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="<?= base_url('assets/js/analytics.js') ?>"></script>

    <?php if (!empty($extra_js)): ?>
    <?= $extra_js ?>
    <?php endif; ?>
</body>
</html>
