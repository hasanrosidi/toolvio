<!-- Footer -->
<footer class="footer-section">
    <div class="container">
        <div class="row g-4">
            <!-- Brand -->
            <div class="col-lg-3 col-md-6">
                <div class="footer-brand">Toolvio</div>
                <p class="footer-desc">Simple Tools. Faster Results. Free online PDF, image, text, and utility tools for everyone.</p>
            </div>

            <?php 
            if (empty($navCategories)) {
                $navCategories = (new \App\Models\ToolCategoryModel())->getActiveWithTools();
            }
            ?>

            <?php if (!empty($navCategories)): ?>
                <?php foreach ($navCategories as $cat): ?>
                    <?php if (!empty($cat['tools'])): ?>
                    <div class="col-lg-3 col-md-6">
                        <h6 class="footer-title"><?= esc($cat['name']) ?></h6>
                        <ul class="footer-links">
                            <?php foreach ($cat['tools'] as $tool): ?>
                            <li><a href="<?= base_url($tool['slug']) ?>"><?= esc($tool['name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Company & Legal -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title">Company</h6>
                <ul class="footer-links">
                    <li><a href="<?= base_url('about') ?>">About Us</a></li>
                    <li><a href="<?= base_url('contact') ?>">Contact</a></li>
                    <li><a href="<?= base_url('blog') ?>">Blog</a></li>
                </ul>

                <h6 class="footer-title mt-4">Legal</h6>
                <ul class="footer-links">
                    <li><a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a></li>
                    <li><a href="<?= base_url('terms-of-service') ?>">Terms of Service</a></li>
                    <li><a href="<?= base_url('disclaimer') ?>">Disclaimer</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom -->
        <div class="footer-bottom text-center">
            <p>&copy; <?= date('Y') ?> Toolvio. All rights reserved.</p>
        </div>
    </div>
</footer>
