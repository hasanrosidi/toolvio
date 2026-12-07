<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Edit Page: <?= esc($page['title']) ?></h1>
        <p class="text-muted mb-0">URL path: <code>/<?= esc($page['slug']) ?></code></p>
    </div>
    <a href="<?= base_url('admin/pages') ?>" class="btn btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Back to Pages
    </a>
</div>

<div class="content-section">
    <form action="<?= base_url('admin/pages/update/' . $page['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Page Title *</label>
                <input type="text" name="title" class="form-control" value="<?= old('title', $page['title']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">URL Slug (read-only)</label>
                <input type="text" class="form-control" value="<?= esc($page['slug']) ?>" disabled>
            </div>

            <div class="col-12">
                <label class="form-label">Page Content (HTML allowed) *</label>
                <textarea name="content" class="form-control" rows="15" required><?= old('content', $page['content']) ?></textarea>
            </div>

            <div class="col-12 mt-4">
                <h5 class="text-primary border-bottom border-secondary pb-2">SEO Metadata</h5>
            </div>

            <div class="col-12">
                <label class="form-label">Meta Title</label>
                <input type="text" name="meta_title" class="form-control" value="<?= old('meta_title', $page['meta_title']) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Meta Description</label>
                <textarea name="meta_description" class="form-control" rows="2"><?= old('meta_description', $page['meta_description']) ?></textarea>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-save me-2"></i> Save Page Changes
                </button>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
