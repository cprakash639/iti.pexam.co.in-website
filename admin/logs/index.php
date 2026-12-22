<?php
/**
 * Activity Logs Viewer
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Activity Logs';
$breadcrumb = ['Activity Logs' => null];

require_once __DIR__ . '/../includes/admin-header.php';
requireRole(['super_admin', 'admin']);
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

// Filters
$moduleFilter = get('module', '');
$actionFilter = get('action', '');
$adminFilter = get('admin', '');
$page = max(1, (int)get('page', 1));
$perPage = 50;
$offset = ($page - 1) * $perPage;

// Build query
$where = [];
$params = [];

if ($moduleFilter) {
    $where[] = "module = ?";
    $params[] = $moduleFilter;
}
if ($actionFilter) {
    $where[] = "action_type = ?";
    $params[] = $actionFilter;
}
if ($adminFilter) {
    $where[] = "admin_id = ?";
    $params[] = $adminFilter;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM activity_logs $whereClause");
$countStmt->execute($params);
$totalLogs = $countStmt->fetchColumn();
$totalPages = ceil($totalLogs / $perPage);

// Get logs
$query = "SELECT * FROM activity_logs $whereClause ORDER BY created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Get unique modules and admins for filters
$modules = $pdo->query("SELECT DISTINCT module FROM activity_logs ORDER BY module")->fetchAll(PDO::FETCH_COLUMN);
$admins = $pdo->query("SELECT DISTINCT admin_id, admin_username, admin_fullname FROM activity_logs ORDER BY admin_username")->fetchAll();

// Get stats for last 7 days
$stats = $pdo->query("
    SELECT action_type, COUNT(*) as count
    FROM activity_logs
    WHERE created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY action_type
")->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Track all admin activities. Logs are automatically deleted after 90 days.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-4 mb-6" style="grid-template-columns: repeat(5, 1fr);">
    <div class="stat-card" style="height: 100px; min-height: 100px;">
        <p class="stat-card-label">Creates (7d)</p>
        <p class="stat-card-value" style="color: var(--success-border);"><?= $stats['create'] ?? 0 ?></p>
    </div>
    <div class="stat-card" style="height: 100px; min-height: 100px;">
        <p class="stat-card-label">Updates (7d)</p>
        <p class="stat-card-value" style="color: var(--primary-600);"><?= $stats['update'] ?? 0 ?></p>
    </div>
    <div class="stat-card" style="height: 100px; min-height: 100px;">
        <p class="stat-card-label">Deletes (7d)</p>
        <p class="stat-card-value" style="color: var(--error-border);"><?= $stats['delete'] ?? 0 ?></p>
    </div>
    <div class="stat-card" style="height: 100px; min-height: 100px;">
        <p class="stat-card-label">Logins (7d)</p>
        <p class="stat-card-value" style="color: #9333ea;"><?= $stats['login'] ?? 0 ?></p>
    </div>
    <div class="stat-card" style="height: 100px; min-height: 100px;">
        <p class="stat-card-label">Total Logs</p>
        <p class="stat-card-value"><?= number_format($totalLogs) ?></p>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" class="flex items-center gap-4 flex-1" style="flex-wrap: wrap;">
        <div class="flex items-center gap-2">
            <label class="text-secondary" style="font-size: 13px;">Module:</label>
            <select name="module" class="form-select" style="width: 140px; height: 40px;">
                <option value="">All Modules</option>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= h($mod) ?>" <?= $moduleFilter === $mod ? 'selected' : '' ?>><?= h(ucfirst($mod)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-secondary" style="font-size: 13px;">Action:</label>
            <select name="action" class="form-select" style="width: 130px; height: 40px;">
                <option value="">All Actions</option>
                <option value="create" <?= $actionFilter === 'create' ? 'selected' : '' ?>>Create</option>
                <option value="update" <?= $actionFilter === 'update' ? 'selected' : '' ?>>Update</option>
                <option value="delete" <?= $actionFilter === 'delete' ? 'selected' : '' ?>>Delete</option>
                <option value="login" <?= $actionFilter === 'login' ? 'selected' : '' ?>>Login</option>
                <option value="logout" <?= $actionFilter === 'logout' ? 'selected' : '' ?>>Logout</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-secondary" style="font-size: 13px;">Admin:</label>
            <select name="admin" class="form-select" style="width: 150px; height: 40px;">
                <option value="">All Admins</option>
                <?php foreach ($admins as $adm): ?>
                    <option value="<?= $adm['admin_id'] ?>" <?= $adminFilter == $adm['admin_id'] ? 'selected' : '' ?>>
                        <?= h($adm['admin_fullname'] ?: $adm['admin_username']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-filter"></i> Filter
        </button>
        <?php if ($moduleFilter || $actionFilter || $adminFilter): ?>
            <a href="/admin/logs/index.php" class="btn btn-sm btn-secondary">
                <i class="fas fa-times"></i> Clear
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- Logs Table -->
<?php if (empty($logs)): ?>
    <div class="table-container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <p class="empty-state-title">No Activity Logs</p>
            <p class="empty-state-text">Activity will appear here as admins make changes.</p>
        </div>
    </div>
<?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 140px;">Time</th>
                    <th>Admin</th>
                    <th style="width: 100px;">Action</th>
                    <th>Module</th>
                    <th>Item</th>
                    <th style="width: 120px;">IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td>
                        <div class="text-primary" style="font-size: 13px;"><?= date('d M Y', strtotime($log['created_at'])) ?></div>
                        <div class="text-muted" style="font-size: 11px;"><?= date('h:i:s A', strtotime($log['created_at'])) ?></div>
                    </td>
                    <td>
                        <div class="font-medium text-primary"><?= h($log['admin_fullname'] ?: $log['admin_username']) ?></div>
                        <div class="text-muted" style="font-size: 11px;">@<?= h($log['admin_username']) ?></div>
                    </td>
                    <td>
                        <?php
                        $actionBadges = [
                            'create' => 'badge-success',
                            'update' => 'badge-info',
                            'delete' => 'badge-error',
                            'login' => 'badge-warning',
                            'logout' => 'badge-gray'
                        ];
                        $actionIcons = [
                            'create' => 'fa-plus',
                            'update' => 'fa-edit',
                            'delete' => 'fa-trash',
                            'login' => 'fa-sign-in-alt',
                            'logout' => 'fa-sign-out-alt'
                        ];
                        ?>
                        <span class="badge <?= $actionBadges[$log['action_type']] ?? 'badge-gray' ?>">
                            <i class="fas <?= $actionIcons[$log['action_type']] ?? 'fa-circle' ?>" style="margin-right: 4px; font-size: 10px;"></i>
                            <?= ucfirst($log['action_type']) ?>
                        </span>
                    </td>
                    <td class="text-secondary"><?= h(ucfirst(str_replace('_', ' ', $log['module']))) ?></td>
                    <td class="text-secondary">
                        <?= $log['item_title'] ? h($log['item_title']) : '<span class="text-muted">-</span>' ?>
                    </td>
                    <td>
                        <code style="font-size: 11px; color: var(--text-muted);"><?= h($log['ip_address']) ?></code>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="flex items-center justify-between mt-6">
        <p class="text-muted" style="font-size: 13px;">
            Showing <?= $offset + 1 ?> - <?= min($offset + $perPage, $totalLogs) ?> of <?= number_format($totalLogs) ?> logs
        </p>
        <div class="flex gap-2">
            <?php if ($page > 1): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="btn btn-sm btn-secondary">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            <?php endif; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="btn btn-sm btn-secondary">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
