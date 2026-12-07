<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Tools Management</h1>
        <p class="text-muted mb-0">Manage website tools, file limits, and active status.</p>
    </div>
</div>

<div class="content-section">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Tool Name</th>
                    <th>Category</th>
                    <th class="text-center">Max Files</th>
                    <th class="text-center">Max Size</th>
                    <th>Allowed Ext</th>
                    <th class="text-center">Featured</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tools as $t): ?>
                <tr>
                    <td><?= $t['id'] ?></td>
                    <td class="text-nowrap">
                        <i class="bi <?= esc($t['icon']) ?> me-2 text-primary"></i>
                        <strong><?= esc($t['name']) ?></strong>
                        <div class="small text-muted">/<?= esc($t['slug']) ?></div>
                    </td>
                    <td><?= esc($t['category_name'] ?? 'Uncategorized') ?></td>
                    <td class="text-center"><?= $t['max_files'] ?></td>
                    <td class="text-center"><?= $t['max_file_size_mb'] ?> MB</td>
                    <td style="max-width: 180px;"><code class="text-wrap"><?= str_replace(',', ', ', esc($t['allowed_extensions'])) ?></code></td>
                    <td class="text-center">
                        <?php if ($t['is_featured']): ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Yes</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">No</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($t['is_active']): ?>
                            <span class="badge bg-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Disabled</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center text-nowrap">
                        <a href="<?= base_url('admin/tools/edit/' . $t['id']) ?>" class="btn btn-sm btn-outline-custom">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="<?= base_url('admin/tools/toggle/' . $t['id']) ?>" class="btn btn-sm <?= $t['is_active'] ? 'btn-outline-danger' : 'btn-outline-success' ?> ms-1">
                            <?= $t['is_active'] ? '<i class="bi bi-slash-circle"></i> Disable' : '<i class="bi bi-check-circle"></i> Enable' ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
