<?php
/**
 * Notice Management - List
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Notice Management';
$breadcrumb = ['Notices' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

// Get filter parameters
$statusFilter = get('status', '');

// Build query with optional filter
$query = "SELECT * FROM notices";
$params = [];

if ($statusFilter === 'new') {
    $query .= " WHERE is_new = 1";
} elseif ($statusFilter === 'active') {
    $query .= " WHERE is_active = 1";
} elseif ($statusFilter === 'inactive') {
    $query .= " WHERE is_active = 0";
}

$query .= " ORDER BY publish_date DESC, created_at DESC";

$notices = $pdo->query($query)->fetchAll();
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Manage your notifications and announcements</p>
    <a href="/admin/notices/add.php" class="btn btn-success">
        <i class="fas fa-plus"></i>
        <span>Add New Notice</span>
    </a>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" class="flex items-center gap-4 flex-1">
        <label class="text-secondary" style="font-size: 13px;">Status:</label>
        <select name="status" onchange="this.form.submit()" class="form-select" style="width: 180px; height: 40px;">
            <option value="">All Notices</option>
            <option value="new" <?= $statusFilter === 'new' ? 'selected' : '' ?>>New Only</option>
            <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
        <?php if ($statusFilter): ?>
            <a href="/admin/notices/index.php" class="btn btn-sm btn-secondary">
                <i class="fas fa-times"></i> Clear
            </a>
        <?php endif; ?>
    </form>
    <span class="text-muted" style="font-size: 13px;">Total: <?= count($notices) ?> notice(s)</span>
</div>

<!-- Notices Table -->
<?php if (empty($notices)): ?>
    <div class="table-container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
            <p class="empty-state-title">No Notices Found</p>
            <p class="empty-state-text">Start by adding your first notice.</p>
            <a href="/admin/notices/add.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Add Notice
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th style="width: 120px;">Date</th>
                    <th style="width: 100px;">Attachment</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 80px;">Homepage</th>
                    <th style="width: 80px;">Popup</th>
                    <th style="width: 120px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notices as $notice): ?>
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-primary"><?= h($notice['title']) ?></span>
                            <?php if ($notice['is_new']): ?>
                                <span class="badge badge-error" style="font-size: 10px; padding: 2px 6px;">NEW</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($notice['content']): ?>
                            <div class="text-muted truncate" style="font-size: 12px; max-width: 300px;"><?= h($notice['content']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-secondary"><?= formatDate($notice['publish_date']) ?></td>
                    <td>
                        <?php if ($notice['attachment_type'] === 'pdf'): ?>
                            <span class="badge badge-error">
                                <i class="fas fa-file-pdf" style="margin-right: 4px;"></i> PDF
                            </span>
                        <?php elseif ($notice['attachment_type'] === 'image'): ?>
                            <span class="badge badge-info">
                                <i class="fas fa-image" style="margin-right: 4px;"></i> Image
                            </span>
                        <?php else: ?>
                            <span class="text-muted">None</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($notice['is_active']): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-gray">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($notice['show_on_homepage']): ?>
                            <i class="fas fa-check-circle text-success"></i>
                        <?php else: ?>
                            <i class="fas fa-times-circle text-muted"></i>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if (!empty($notice['show_as_popup'])): ?>
                            <i class="fas fa-bell text-success" title="Will show as homepage popup"></i>
                        <?php else: ?>
                            <i class="fas fa-times-circle text-muted" title="Not set for popup"></i>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-buttons justify-end">
                            <?php if ($notice['attachment_path']): ?>
                                <a href="/<?= h($notice['attachment_path']) ?>" target="_blank"
                                   class="btn btn-icon btn-sm btn-secondary" title="View Attachment">
                                    <i class="fas fa-eye"></i>
                                </a>
                            <?php endif; ?>
                            <a href="/admin/notices/edit.php?id=<?= $notice['id'] ?>"
                               class="btn btn-icon btn-sm btn-secondary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="/admin/notices/delete.php" method="POST" class="inline"
                                  onsubmit="return confirmDelete('Are you sure you want to delete this notice?')">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= $notice['id'] ?>">
                                <button type="submit" class="btn btn-icon btn-sm btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
