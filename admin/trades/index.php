<?php
/**
 * Trades Management - List
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Homepage Trades';
$breadcrumb = ['Homepage Trades' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

// Fetch trades ordered by display order
$stmt = $pdo->prepare("SELECT * FROM trades ORDER BY display_order ASC, name ASC");
$stmt->execute();
$trades = $stmt->fetchAll();
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Manage the trade cards displayed on the homepage</p>
    <a href="/admin/trades/add.php" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        <span>Add New Trade</span>
    </a>
</div>

<!-- Trades Table -->
<?php if (empty($trades)): ?>
    <div class="table-container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-tools"></i>
            </div>
            <p class="empty-state-title">No Trades Found</p>
            <p class="empty-state-text">Add your first trade to display on the homepage.</p>
            <a href="/admin/trades/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Trade
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Trade Name</th>
                    <th style="width: 100px;">Duration</th>
                    <th style="width: 100px;">Intake</th>
                    <th style="width: 80px;">Links</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 100px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trades as $trade): ?>
                <tr>
                    <td>
                        <span class="text-muted" style="font-family: monospace; font-size: 12px;"><?= $trade['display_order'] ?></span>
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="thumbnail" style="background: var(--accent-500); background: linear-gradient(135deg, var(--primary-100), var(--accent-500)/20);">
                                <i class="fas <?= h($trade['icon']) ?>" style="color: var(--accent-600);"></i>
                            </div>
                            <div>
                                <div class="font-medium text-primary"><?= h($trade['name']) ?></div>
                                <div class="text-muted" style="font-size: 11px; text-transform: uppercase;"><?= h($trade['short_name']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="text-secondary"><?= h($trade['duration']) ?></td>
                    <td class="text-secondary"><?= h($trade['intake']) ?> Seats</td>
                    <td>
                        <div class="flex gap-2">
                            <?php if ($trade['pdf_link']): ?>
                                <a href="<?= h($trade['pdf_link']) ?>" target="_blank"
                                   class="text-error" title="Syllabus PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted" title="No Syllabus"><i class="fas fa-file-pdf"></i></span>
                            <?php endif; ?>
                            <?php if (!empty($trade['notes_link'])): ?>
                                <a href="<?= h($trade['notes_link']) ?>" target="_blank"
                                   style="color: var(--warning-border);" title="Notes">
                                    <i class="fas fa-sticky-note"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted" title="No Notes"><i class="fas fa-sticky-note"></i></span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <?php if ($trade['is_active']): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-gray">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-buttons justify-end">
                            <a href="/admin/trades/edit.php?id=<?= $trade['id'] ?>"
                               class="btn btn-icon btn-sm btn-secondary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="/admin/trades/delete.php?id=<?= $trade['id'] ?>"
                               class="btn btn-icon btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this trade?');"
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
    <p class="text-muted mt-4" style="font-size: 13px;">Total: <?= count($trades) ?> trade(s)</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
