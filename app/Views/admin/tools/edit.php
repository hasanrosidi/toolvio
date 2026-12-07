<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Edit Tool: <?= esc($tool['name']) ?></h1>
        <p class="text-muted mb-0">Update tool settings, limits, and SEO parameters.</p>
    </div>
    <a href="<?= base_url('admin/tools') ?>" class="btn btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Back to Tools
    </a>
</div>

<div class="content-section">
    <form action="<?= base_url('admin/tools/update/' . $tool['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tool Name</label>
                <input type="text" name="name" class="form-control" value="<?= old('name', $tool['name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $tool['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Short Description</label>
                <input type="text" name="short_description" class="form-control" value="<?= old('short_description', $tool['short_description']) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Full Description (HTML allowed)</label>
                <textarea name="description" class="form-control" rows="4"><?= old('description', $tool['description']) ?></textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Max Files Allowed</label>
                <input type="number" name="max_files" class="form-control" value="<?= old('max_files', $tool['max_files']) ?>" min="1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Max File Size (MB)</label>
                <input type="number" name="max_file_size_mb" class="form-control" value="<?= old('max_file_size_mb', $tool['max_file_size_mb']) ?>" min="1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Allowed Extensions (comma separated)</label>
                <input type="text" name="allowed_extensions" class="form-control" value="<?= old('allowed_extensions', $tool['allowed_extensions']) ?>" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="<?= old('sort_order', $tool['sort_order']) ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" <?= $tool['is_featured'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_featured">Featured on Homepage</label>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= $tool['is_active'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">Tool Active</label>
                </div>
            </div>

            <h5 class="mt-4 text-primary">SEO Settings</h5>
            <div class="col-12">
                <label class="form-label">Meta Title</label>
                <input type="text" name="meta_title" class="form-control" value="<?= old('meta_title', $tool['meta_title']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Meta Description</label>
                <textarea name="meta_description" class="form-control" rows="2"><?= old('meta_description', $tool['meta_description']) ?></textarea>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-save me-2"></i> Save Changes
                </button>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
