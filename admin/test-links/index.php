<?php
/**
 * Test Links Management - List
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Test Links Management';
$breadcrumb = ['Test Links' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

// Get filter
$yearFilter = get('year', '');

// Build query
$query = "SELECT * FROM test_links";
if ($yearFilter) {
    $query .= " WHERE year = :year";
}
$query .= " ORDER BY year, display_order, trade_name";

$stmt = $pdo->prepare($query);
if ($yearFilter) {
    $stmt->bindValue(':year', $yearFilter);
}
$stmt->execute();
$testLinks = $stmt->fetchAll();

// Group by year
$linksByYear = ['1st' => [], '2nd' => []];
foreach ($testLinks as $link) {
    $linksByYear[$link['year']][] = $link;
}
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Manage test links for all trades (1st & 2nd Year)</p>
    <a href="/admin/test-links/add.php" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        <span>Add New Test Link</span>
    </a>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" class="flex items-center gap-4 flex-1">
        <label class="text-secondary" style="font-size: 13px;">Year:</label>
        <select name="year" onchange="this.form.submit()" class="form-select" style="width: 150px; height: 40px;">
            <option value="">All Years</option>
            <option value="1st" <?= $yearFilter === '1st' ? 'selected' : '' ?>>1st Year</option>
            <option value="2nd" <?= $yearFilter === '2nd' ? 'selected' : '' ?>>2nd Year</option>
        </select>
        <?php if ($yearFilter): ?>
            <a href="/admin/test-links/index.php" class="btn btn-sm btn-secondary">
                <i class="fas fa-times"></i> Clear
            </a>
        <?php endif; ?>
    </form>
    <span class="text-muted" style="font-size: 13px;">Total: <?= count($testLinks) ?> link(s)</span>
</div>

<?php if (empty($testLinks)): ?>
    <div class="table-container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-link"></i>
            </div>
            <p class="empty-state-title">No Test Links Found</p>
            <p class="empty-state-text">Add your first test link to get started.</p>
            <a href="/admin/test-links/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Test Link
            </a>
        </div>
    </div>
<?php else: ?>

<!-- 1st Year Section -->
<?php if (!$yearFilter || $yearFilter === '1st'): ?>
<?php if (!empty($linksByYear['1st'])): ?>
<div class="card mb-6" style="overflow: hidden;">
    <div style="background: var(--primary-600); color: white; padding: 16px 20px;">
        <h3 style="font-size: 16px; font-weight: 600;">
            <i class="fas fa-book-open" style="margin-right: 8px;"></i>1st Year Test Links
        </h3>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Trade Name</th>
                <th>Test Link</th>
                <th style="width: 100px;">Status</th>
                <th style="width: 100px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($linksByYear['1st'] as $link): ?>
            <tr>
                <td class="font-medium text-primary"><?= h($link['trade_name']) ?></td>
                <td>
                    <a href="<?= h($link['test_link']) ?>" target="_blank" class="text-secondary" style="max-width: 300px; display: block; word-break: break-all;">
                        <?= h($link['test_link']) ?>
                    </a>
                </td>
                <td>
                    <?php if ($link['is_active']): ?>
                        <span class="badge badge-success">Active</span>
                    <?php else: ?>
                        <span class="badge badge-gray">Inactive</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="action-buttons justify-end">
                        <a href="/admin/test-links/edit.php?id=<?= $link['id'] ?>"
                           class="btn btn-icon btn-sm btn-secondary" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="/admin/test-links/delete.php" method="POST" class="inline"
                              onsubmit="return confirmDelete('Delete this test link?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= $link['id'] ?>">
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
<?php endif; ?>

<!-- 2nd Year Section -->
<?php if (!$yearFilter || $yearFilter === '2nd'): ?>
<?php if (!empty($linksByYear['2nd'])): ?>
<div class="card" style="overflow: hidden;">
    <div style="background: var(--success-border); color: white; padding: 16px 20px;">
        <h3 style="font-size: 16px; font-weight: 600;">
            <i class="fas fa-graduation-cap" style="margin-right: 8px;"></i>2nd Year Test Links
        </h3>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Trade Name</th>
                <th>Test Link</th>
                <th style="width: 100px;">Status</th>
                <th style="width: 100px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($linksByYear['2nd'] as $link): ?>
            <tr>
                <td class="font-medium text-primary"><?= h($link['trade_name']) ?></td>
                <td>
                    <a href="<?= h($link['test_link']) ?>" target="_blank" class="text-secondary" style="max-width: 300px; display: block; word-break: break-all;">
                        <?= h($link['test_link']) ?>
                    </a>
                </td>
                <td>
                    <?php if ($link['is_active']): ?>
                        <span class="badge badge-success">Active</span>
                    <?php else: ?>
                        <span class="badge badge-gray">Inactive</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="action-buttons justify-end">
                        <a href="/admin/test-links/edit.php?id=<?= $link['id'] ?>"
                           class="btn btn-icon btn-sm btn-secondary" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="/admin/test-links/delete.php" method="POST" class="inline"
                              onsubmit="return confirmDelete('Delete this test link?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= $link['id'] ?>">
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
<?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
