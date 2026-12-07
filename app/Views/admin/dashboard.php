<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Dashboard</h1>
        <p class="text-muted mb-0">Overview of tool usage, job processing, and storage stats.</p>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-arrow-repeat"></i>
            </div>
            <div class="stat-value"><?= number_format($stats['total']) ?></div>
            <div class="stat-label">Conversions Today</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-value"><?= number_format($stats['completed']) ?></div>
            <div class="stat-label">Successful Today</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="stat-value"><?= number_format($stats['failed']) ?></div>
            <div class="stat-label">Failed Today</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-hdd-network"></i>
            </div>
            <div class="stat-value"><?= esc($storage_usage['total_human']) ?></div>
            <div class="stat-label">Storage Usage</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Conversion Jobs -->
    <div class="col-lg-8">
        <div class="content-section mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h5 mb-0">Recent Conversion Jobs</h3>
                <a href="<?= base_url('admin/conversion-jobs') ?>" class="btn btn-sm btn-outline-custom">View All</a>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Tool</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Input Files</th>
                            <th class="text-center">Queued At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_jobs)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No jobs found today.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recent_jobs as $job): ?>
                            <tr>
                                <td>#<?= $job['id'] ?></td>
                                <td><strong><?= esc($job['tool_slug']) ?></strong></td>
                                <td class="text-center">
                                    <span class="badge-status badge-<?= esc($job['status']) ?>">
                                        <?= ucfirst($job['status']) ?>
                                    </span>
                                </td>
                                <td class="text-center"><?= $job['input_file_count'] ?> file(s)</td>
                                <td class="text-center"><?= date('H:i:s', strtotime($job['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Sidebar Stats -->
    <div class="col-lg-4">
        <!-- Most Used Tools -->
        <div class="content-section mb-4">
            <h3 class="h5 mb-3">Top Tools</h3>
            <?php if (empty($most_used_tools)): ?>
            <p class="text-muted small">No conversion stats yet.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush bg-transparent">
                    <?php foreach ($most_used_tools as $toolStat): ?>
                    <li class="list-group-item bg-transparent border-color text-secondary d-flex justify-content-between align-items-center px-0">
                        <span><i class="bi bi-tools text-primary me-2"></i><?= esc($toolStat['tool_slug']) ?></span>
                        <span class="badge bg-primary rounded-pill"><?= $toolStat['usage_count'] ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Recent Contact Messages -->
        <div class="content-section mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h5 mb-0">Recent Messages</h3>
                <a href="<?= base_url('admin/contact-messages') ?>" class="btn btn-sm btn-outline-custom">View All</a>
            </div>
            <?php if (empty($recent_messages)): ?>
            <p class="text-muted small">No recent messages.</p>
            <?php else: ?>
                <div class="list-group list-group-flush bg-transparent">
                    <?php foreach ($recent_messages as $msg): ?>
                    <div class="list-group-item bg-transparent border-color px-0">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1 text-primary"><?= esc($msg['name']) ?></h6>
                            <small class="text-muted"><?= date('d M', strtotime($msg['created_at'])) ?></small>
                        </div>
                        <p class="mb-1 small text-secondary text-truncate"><?= esc($msg['subject'] ?: $msg['message']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
