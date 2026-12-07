<?php if (!empty($breadcrumb) && is_array($breadcrumb)): ?>
<section class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>"><i class="bi bi-house-door"></i> Home</a></li>
                <?php foreach ($breadcrumb as $item): ?>
                    <?php if (!empty($item['active'])): ?>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($item['title']) ?></li>
                    <?php else: ?>
                        <li class="breadcrumb-item"><a href="<?= esc($item['url']) ?>"><?= esc($item['title']) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>
    </div>
</section>
<?php endif; ?>
