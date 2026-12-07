<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-main">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">
            <i class="bi bi-tools me-1"></i>Toolvio
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

                <?php 
                if (empty($navCategories)) {
                    $navCategories = (new \App\Models\ToolCategoryModel())->getActiveWithTools();
                }
                ?>

                <?php if (!empty($navCategories)): ?>
                    <?php foreach ($navCategories as $cat): ?>
                        <?php if (!empty($cat['tools'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi <?= esc($cat['icon'] ?? 'bi-tools') ?> me-1"></i><?= esc($cat['name']) ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php foreach ($cat['tools'] as $tool): ?>
                                <li>
                                    <a class="dropdown-item" href="<?= base_url($tool['slug']) ?>">
                                        <i class="bi <?= esc($tool['icon'] ?? 'bi-tools') ?>"></i> <?= esc($tool['name']) ?>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Blog -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('blog') ?>">Blog</a>
                </li>

                <!-- About -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('about') ?>">About</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
