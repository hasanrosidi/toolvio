<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Static Pages Management</h1>
        <p class="text-muted mb-0">Edit content for About, Contact, Privacy Policy, Terms of Service, and Disclaimer.</p>
    </div>
</div>

<div class="content-section">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Page Name</th>
                    <th>URL Slug</th>
                    <th>Meta Title</th>
                    <th>Last Updated</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pages as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td>
                        <strong class="text-white"><?= esc($p['title']) ?></strong>
                    </td>
                    <td><code>/<?= esc($p['slug']) ?></code></td>
                    <td class="small text-muted"><?= esc($p['meta_title'] ?: '-') ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($p['updated_at'] ?? $p['created_at'])) ?></td>
                    <td class="text-center text-nowrap">
                        <a href="<?= base_url($p['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-custom" title="View Page">
                            <i class="bi bi-box-arrow-up-right"></i> View
                        </a>
                        <a href="<?= base_url('admin/pages/edit/' . $p['id']) ?>" class="btn btn-sm btn-primary-custom ms-1">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
