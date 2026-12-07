<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Conversion Jobs</h1>
        <p class="text-muted mb-0">Monitor processing queue, completed conversions, and errors.</p>
    </div>

    <!-- Filter Buttons -->
    <div class="btn-group">
        <a href="<?= base_url('admin/conversion-jobs') ?>" class="btn btn-sm <?= empty($status_filter) ? 'btn-primary' : 'btn-outline-custom' ?>">All</a>
        <a href="<?= base_url('admin/conversion-jobs?status=completed') ?>" class="btn btn-sm <?= $status_filter === 'completed' ? 'btn-primary' : 'btn-outline-custom' ?>">Completed</a>
        <a href="<?= base_url('admin/conversion-jobs?status=failed') ?>" class="btn btn-sm <?= $status_filter === 'failed' ? 'btn-primary' : 'btn-outline-custom' ?>">Failed</a>
        <a href="<?= base_url('admin/conversion-jobs?status=pending') ?>" class="btn btn-sm <?= $status_filter === 'pending' ? 'btn-primary' : 'btn-outline-custom' ?>">Pending</a>
    </div>
</div>

<div class="content-section">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Job ID</th>
                    <th>Tool</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Input Files</th>
                    <th class="text-center">Size</th>
                    <th class="text-center">Created At</th>
                    <th class="text-center">Expires At</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($jobs)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No conversion jobs found.</td></tr>
                <?php else: ?>
                    <?php foreach ($jobs as $j): ?>
                    <tr>
                        <td><code><?= esc($j['job_token']) ?></code></td>
                        <td><strong><?= esc($j['tool_slug']) ?></strong></td>
                        <td class="text-center">
                            <span class="badge-status badge-<?= esc($j['status']) ?>">
                                <?= ucfirst($j['status']) ?>
                            </span>
                        </td>
                        <td class="text-center"><?= $j['input_file_count'] ?></td>
                        <td class="text-center"><?= (new \App\Libraries\TemporaryFileManager())->formatBytes($j['total_input_size']) ?></td>
                        <td class="text-center"><?= date('Y-m-d H:i', strtotime($j['created_at'])) ?></td>
                        <td class="text-center"><?= $j['expires_at'] ? date('H:i:s', strtotime($j['expires_at'])) : '-' ?></td>
                        <td class="text-center text-nowrap">
                            <a href="<?= base_url('admin/conversion-jobs/view/' . $j['id']) ?>" class="btn btn-sm btn-outline-custom">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <a href="<?= base_url('admin/conversion-jobs/delete/' . $j['id']) ?>" onclick="return confirm('Delete this job?')" class="btn btn-sm btn-outline-danger ms-1" title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
