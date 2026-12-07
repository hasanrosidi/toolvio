<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= $this->include('partials/breadcrumb') ?>

<section class="section" style="padding-top: 1.5rem;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 style="font-size: 2.2rem; margin-bottom: 1.5rem; color: #FFFFFF; font-weight: 700;"><?= esc($page['title'] ?? 'About Toolvio') ?></h1>

                <div class="content-section article-body">
                    <?= $page['content'] ?? '' ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
