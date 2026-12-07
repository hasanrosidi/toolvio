<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Job Detail #<?= $job['id'] ?></h1>
        <p class="text-muted mb-0">Job Token: <code><?= esc($job['job_token']) ?></code></p>
    </div>
    <a href="<?= base_url('admin/conversion-jobs') ?>" class="btn btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Back to Jobs
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="content-section">
            <h5 class="text-primary mb-3">Job Metadata</h5>
            <table class="table table-dark table-striped text-secondary small">
                <tr><th>Tool</th><td><?= esc($job['tool_slug']) ?></td></tr>
                <tr><th>Status</th><td><span class="badge-status badge-<?= esc($job['status']) ?>"><?= ucfirst($job['status']) ?></span></td></tr>
                <tr><th>Download Token</th><td><code><?= esc($job['download_token'] ?? 'N/A') ?></code></td></tr>
                <tr><th>IP Hash</th><td><code><?= esc($job['ip_hash']) ?></code></td></tr>
                <tr><th>Queued At</th><td><?= $job['queued_at'] ?></td></tr>
                <tr><th>Started At</th><td><?= $job['started_at'] ?? 'N/A' ?></td></tr>
                <tr><th>Completed At</th><td><?= $job['completed_at'] ?? 'N/A' ?></td></tr>
                <tr><th>Expires At</th><td><?= $job['expires_at'] ?></td></tr>
            </table>

            <?php if (!empty($job['error_message'])): ?>
            <div class="alert alert-custom alert-error-custom mt-3">
                <strong>Error Code:</strong> <?= esc($job['error_code']) ?><br>
                <strong>Error Message:</strong> <?= esc($job['error_message']) ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="content-section">
            <h5 class="text-primary mb-3">Associated Files</h5>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Original Name</th>
                            <th>Size</th>
                            <th>Deleted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($files as $f): ?>
                        <tr>
                            <td><span class="badge bg-<?= $f['file_role'] === 'input' ? 'info' : 'success' ?>"><?= strtoupper($f['file_role']) ?></span></td>
                            <td><?= esc($f['original_name']) ?></td>
                            <td><?= (new \App\Libraries\TemporaryFileManager())->formatBytes($f['file_size']) ?></td>
                            <td><?= $f['is_deleted'] ? '<span class="text-danger">Yes</span>' : '<span class="text-success">No</span>' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
