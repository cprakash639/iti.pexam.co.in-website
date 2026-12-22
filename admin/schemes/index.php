<?php
/**
 * Schemes Management - List
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Government Schemes';
$breadcrumb = ['Schemes' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

// Fetch schemes ordered by display order
$stmt = $pdo->prepare("SELECT * FROM schemes ORDER BY display_order ASC");
$stmt->execute();
$schemes = $stmt->fetchAll();
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Manage the government schemes displayed on the homepage</p>
    <a href="/admin/schemes/add.php" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        <span>Add New Scheme</span>
    </a>
</div>

<!-- Schemes Table -->
<?php if (empty($schemes)): ?>
    <div class="table-container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-hand-holding-heart"></i>
            </div>
            <p class="empty-state-title">No Schemes Found</p>
            <p class="empty-state-text">Add your first government scheme.</p>
            <a href="/admin/schemes/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Scheme
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Scheme Name</th>
                    <th>Description</th>
                    <th style="width: 100px;">Link</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 100px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schemes as $scheme): ?>
                <tr>
                    <td>
                        <span class="text-muted" style="font-family: monospace; font-size: 12px;"><?= $scheme['display_order'] ?></span>
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="thumbnail" style="background: var(--primary-100);">
                                <i class="fas <?= h($scheme['icon']) ?>" style="color: var(--primary-600);"></i>
                            </div>
                            <span class="font-medium text-primary"><?= h($scheme['name']) ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="text-secondary truncate" style="max-width: 250px;"><?= h($scheme['description']) ?></div>
                    </td>
                    <td>
                        <?php if ($scheme['link']): ?>
                            <a href="<?= h($scheme['link']) ?>" target="_blank" class="btn btn-sm btn-secondary">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($scheme['is_active']): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-gray">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-buttons justify-end">
                            <a href="/admin/schemes/edit.php?id=<?= $scheme['id'] ?>"
                               class="btn btn-icon btn-sm btn-secondary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="/admin/schemes/delete.php?id=<?= $scheme['id'] ?>"
                               class="btn btn-icon btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this scheme?');"
                               title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="text-muted mt-4" style="font-size: 13px;">Total: <?= count($schemes) ?> scheme(s)</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
