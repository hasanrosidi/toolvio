<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Blog Articles</h1>
        <p class="text-muted mb-0">Create, edit, and publish blog articles and tutorials.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/articles/create') ?>" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i> New Article
        </a>
    </div>
</div>

<!-- Filter Tabs -->
<div class="mb-4">
    <div class="btn-group">
        <a href="<?= base_url('admin/articles') ?>" class="btn btn-sm <?= empty($status_filter) ? 'btn-primary' : 'btn-outline-custom' ?>">All Articles</a>
        <a href="<?= base_url('admin/articles?status=published') ?>" class="btn btn-sm <?= $status_filter === 'published' ? 'btn-primary' : 'btn-outline-custom' ?>">Published</a>
        <a href="<?= base_url('admin/articles?status=draft') ?>" class="btn btn-sm <?= $status_filter === 'draft' ? 'btn-primary' : 'btn-outline-custom' ?>">Drafts</a>
        <a href="<?= base_url('admin/articles?status=scheduled') ?>" class="btn btn-sm <?= $status_filter === 'scheduled' ? 'btn-primary' : 'btn-outline-custom' ?>">Scheduled</a>
    </div>
</div>

<div class="content-section">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Title</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Views</th>
                    <th class="text-center">Published At</th>
                    <th class="text-center">Created At</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($articles)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No articles found. Click "New Article" to create one.</td></tr>
                <?php else: ?>
                    <?php foreach ($articles as $a): ?>
                    <tr>
                        <td><?= $a['id'] ?></td>
                        <td>
                            <strong><?= esc($a['title']) ?></strong>
                            <div class="small text-muted">/blog/<?= esc($a['slug']) ?></div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-<?= $a['status'] === 'published' ? 'success' : ($a['status'] === 'draft' ? 'secondary' : 'warning') ?>">
                                <?= ucfirst($a['status']) ?>
                            </span>
                        </td>
                        <td class="text-center"><i class="bi bi-eye me-1 text-muted"></i><?= number_format($a['view_count']) ?></td>
                        <td class="text-center"><?= $a['published_at'] ? date('Y-m-d H:i', strtotime($a['published_at'])) : '-' ?></td>
                        <td class="text-center"><?= date('Y-m-d H:i', strtotime($a['created_at'])) ?></td>
                        <td class="text-center text-nowrap">
                            <a href="<?= base_url('blog/' . $a['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-custom" title="Preview">
                                <i class="bi bi-box-arrow-up-right"></i> View
                            </a>
                            <a href="<?= base_url('admin/articles/edit/' . $a['id']) ?>" class="btn btn-sm btn-outline-custom ms-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="<?= base_url('admin/articles/delete/' . $a['id']) ?>" onclick="return confirm('Delete this article?')" class="btn btn-sm btn-outline-danger ms-1" title="Delete">
                                <i class="bi bi-trash"></i> Delete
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
