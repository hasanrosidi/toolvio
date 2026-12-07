<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Visitor Data & Analytics System</h1>
        <p class="text-muted mb-0">Privacy-first analytics, conversion funnels, top tools, and traffic insights.</p>
    </div>
    <div>
        <div class="btn-group">
            <a href="?days=7" class="btn btn-outline-custom btn-sm <?= ($days == 7) ? 'active' : '' ?>">Last 7 Days</a>
            <a href="?days=30" class="btn btn-outline-custom btn-sm <?= ($days == 30) ? 'active' : '' ?>">Last 30 Days</a>
            <a href="?days=90" class="btn btn-outline-custom btn-sm <?= ($days == 90) ? 'active' : '' ?>">Last 90 Days</a>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="content-section text-center py-3">
            <div class="small text-muted mb-1"><i class="bi bi-eye me-1"></i>Total Page Views</div>
            <div class="h2 text-white font-weight-bold mb-0"><?= number_format($totalPageViews) ?></div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="content-section text-center py-3">
            <div class="small text-muted mb-1"><i class="bi bi-people me-1"></i>Unique Sessions</div>
            <div class="h2 text-primary font-weight-bold mb-0"><?= number_format($uniqueSessions) ?></div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="content-section text-center py-3">
            <div class="small text-muted mb-1"><i class="bi bi-check2-circle me-1"></i>Conversions Done</div>
            <div class="h2 text-success font-weight-bold mb-0"><?= number_format($totalConversions) ?></div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="content-section text-center py-3">
            <div class="small text-muted mb-1"><i class="bi bi-download me-1"></i>Completed Downloads</div>
            <div class="h2 text-accent font-weight-bold mb-0"><?= number_format($totalDownloads) ?></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Top Tools -->
    <div class="col-lg-6">
        <div class="content-section h-100">
            <h5 class="mb-3 text-white"><i class="bi bi-trophy me-2 text-warning"></i>Most Popular Tools (Completed Conversions)</h5>
            <?php if (empty($topTools)): ?>
                <p class="text-muted small">No conversion data recorded yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Tool</th>
                                <th class="text-center">Completed Conversions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topTools as $tt): ?>
                            <tr>
                                <td><strong class="text-white"><?= esc(ucwords(str_replace('-', ' ', $tt['tool_slug']))) ?></strong></td>
                                <td class="text-center"><span class="badge bg-primary"><?= number_format($tt['usage_count']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Traffic Sources -->
    <div class="col-lg-6">
        <div class="content-section h-100">
            <h5 class="mb-3 text-white"><i class="bi bi-globe me-2 text-info"></i>Top Traffic Sources (Referrers)</h5>
            <?php if (empty($topReferrers)): ?>
                <p class="text-muted small">No traffic source data recorded yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Domain Source</th>
                                <th class="text-center">Hits</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topReferrers as $ref): ?>
                            <tr>
                                <td><code class="text-info"><?= esc($ref['referrer_domain'] ?: 'direct') ?></code></td>
                                <td class="text-center"><strong><?= number_format($ref['count']) ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Devices & Browsers -->
    <div class="col-lg-6">
        <div class="content-section">
            <h5 class="mb-3 text-white"><i class="bi bi-phone me-2 text-primary"></i>Device Types</h5>
            <ul class="list-group list-group-flush bg-transparent">
                <?php foreach ($deviceTypes as $d): ?>
                <li class="list-group-item bg-transparent text-white d-flex justify-content-between border-secondary px-0">
                    <span><i class="bi bi-display me-2"></i><?= esc(ucfirst($d['device_type'] ?: 'desktop')) ?></span>
                    <strong><?= number_format($d['count']) ?></strong>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="content-section">
            <h5 class="mb-3 text-white"><i class="bi bi-browser-chrome me-2 text-success"></i>Browser Families</h5>
            <ul class="list-group list-group-flush bg-transparent">
                <?php foreach ($browsers as $b): ?>
                <li class="list-group-item bg-transparent text-white d-flex justify-content-between border-secondary px-0">
                    <span><i class="bi bi-globe2 me-2"></i><?= esc($b['browser_family'] ?: 'Other') ?></span>
                    <strong><?= number_format($b['count']) ?></strong>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
