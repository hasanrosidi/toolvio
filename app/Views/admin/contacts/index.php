<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-header">
    <div>
        <h1>Contact Messages</h1>
        <p class="text-muted mb-0">Inquiries submitted through the contact form.</p>
    </div>
</div>

<div class="content-section">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No contact messages yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($messages as $m): ?>
                    <tr>
                        <td class="text-nowrap"><?= date('Y-m-d H:i', strtotime($m['created_at'])) ?></td>
                        <td><strong><?= esc($m['name']) ?></strong></td>
                        <td><a href="mailto:<?= esc($m['email']) ?>" class="text-info"><?= esc($m['email']) ?></a></td>
                        <td><?= esc($m['subject'] ?: 'No Subject') ?></td>
                        <td style="max-width:300px; font-size:0.85rem;"><?= nl2br(esc($m['message'])) ?></td>
                        <td class="text-center">
                            <span class="badge bg-<?= $m['status'] === 'new' ? 'primary' : 'secondary' ?>">
                                <?= ucfirst($m['status']) ?>
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            <?php if ($m['status'] === 'new'): ?>
                            <a href="<?= base_url('admin/contact-messages/read/' . $m['id']) ?>" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-check2"></i> Mark Read
                            </a>
                            <?php endif; ?>
                            <a href="<?= base_url('admin/contact-messages/delete/' . $m['id']) ?>" onclick="return confirm('Delete message?')" class="btn btn-sm btn-outline-danger <?= $m['status'] === 'new' ? 'ms-1' : '' ?>" title="Delete">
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
