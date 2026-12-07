<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Website Settings</h1>
        <p class="text-muted mb-0">Configure global website options, limits, and server limits.</p>
    </div>
</div>

<div class="content-section">
    <form action="<?= base_url('admin/settings/update') ?>" method="post">
        <?= csrf_field() ?>

        <h5 class="text-primary mb-3">General Information</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Site Name</label>
                <input type="text" name="site_name" class="form-control" value="<?= esc($settings['site_name'] ?? 'Toolvio') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Site Tagline</label>
                <input type="text" name="site_tagline" class="form-control" value="<?= esc($settings['site_tagline'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Site Description</label>
                <textarea name="site_description" class="form-control" rows="2"><?= esc($settings['site_description'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Contact Email</label>
                <input type="email" name="contact_email" class="form-control" value="<?= esc($settings['contact_email'] ?? '') ?>">
            </div>
        </div>

        <h5 class="text-primary mb-3">Processing & Server Limits</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Max Queue Jobs (Pending + Processing Limit)</label>
                <input type="number" name="max_queue_jobs" class="form-control" value="<?= esc($settings['max_queue_jobs'] ?? 10) ?>" min="1" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Temporary File Lifetime (Minutes)</label>
                <input type="number" name="temporary_file_lifetime_minutes" class="form-control" value="<?= esc($settings['temporary_file_lifetime_minutes'] ?? 30) ?>" min="5" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Default Max File Size (MB)</label>
                <input type="number" name="default_max_file_size_mb" class="form-control" value="<?= esc($settings['default_max_file_size_mb'] ?? 10) ?>" min="1" required>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintenance_mode" <?= !empty($settings['maintenance_mode']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="maintenance_mode">Maintenance Mode</label>
                </div>
            </div>
        </div>

        <h5 class="text-primary mb-3">Analytics & Header Scripts</h5>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label">Analytics / Tracking Script</label>
                <textarea name="analytics_code" class="form-control" rows="3" placeholder="<script>...</script>"><?= esc($settings['analytics_code'] ?? '') ?></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary-custom">
            <i class="bi bi-save me-2"></i> Save Settings
        </button>
    </form>
</div>

<?= $this->endSection() ?>
