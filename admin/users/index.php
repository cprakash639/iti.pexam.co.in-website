<?php
/**
 * Admin Users Management
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Admin Users';
$breadcrumb = ['Users' => null];

require_once __DIR__ . '/../includes/admin-header.php';
requireRole(['super_admin', 'admin']);

$admins = getAllAdmins();
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Manage admin users and their access levels</p>
    <?php if (isSuperAdmin()): ?>
    <a href="/admin/users/add.php" class="btn btn-primary">
        <i class="fas fa-user-plus"></i>
        <span>Add New Admin</span>
    </a>
    <?php endif; ?>
</div>

<!-- Users Table -->
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>User</th>
                <th style="width: 120px;">Role</th>
                <th style="width: 100px;">Status</th>
                <th style="width: 160px;">Last Login</th>
                <th style="width: 140px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($admins as $admin): ?>
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="thumbnail" style="border-radius: 50%; background: var(--primary-100);">
                            <i class="fas fa-user" style="color: var(--primary-600);"></i>
                        </div>
                        <div>
                            <div class="font-medium text-primary"><?= h($admin['full_name'] ?: $admin['username']) ?></div>
                            <div class="text-muted" style="font-size: 12px;">@<?= h($admin['username']) ?></div>
                        </div>
                    </div>
                </td>
                <td>
                    <?php
                    $roleColors = [
                        'super_admin' => 'badge-error',
                        'admin' => 'badge-info',
                        'editor' => 'badge-gray'
                    ];
                    ?>
                    <span class="badge <?= $roleColors[$admin['role']] ?? 'badge-gray' ?>">
                        <?= getRoleDisplayName($admin['role']) ?>
                    </span>
                </td>
                <td>
                    <?php if ($admin['is_active']): ?>
                        <span class="badge badge-success">Active</span>
                    <?php else: ?>
                        <span class="badge badge-gray">Inactive</span>
                    <?php endif; ?>
                </td>
                <td class="text-muted" style="font-size: 13px;">
                    <?= $admin['last_login'] ? formatDate($admin['last_login'], 'd M Y, h:i A') : 'Never' ?>
                </td>
                <td>
                    <div class="action-buttons justify-end">
                        <?php if ($admin['role'] === 'editor' && isSuperAdmin()): ?>
                        <a href="/admin/users/permissions.php?id=<?= $admin['id'] ?>"
                           class="btn btn-icon btn-sm btn-secondary" title="Manage Permissions"
                           style="color: #9333ea;">
                            <i class="fas fa-user-shield"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (isSuperAdmin() || $admin['id'] == getAdminId()): ?>
                        <a href="/admin/users/edit.php?id=<?= $admin['id'] ?>"
                           class="btn btn-icon btn-sm btn-secondary" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (isSuperAdmin() && $admin['id'] != getAdminId()): ?>
                        <form action="/admin/users/delete.php" method="POST" class="inline"
                              onsubmit="return confirmDelete('Delete this admin user?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                            <button type="submit" class="btn btn-icon btn-sm btn-danger" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Role Permissions Info -->
<div class="card mt-6" style="background: var(--info-bg); border-color: var(--info-border);">
    <div class="card-body">
        <h4 class="font-semibold mb-3" style="color: var(--info-text);">
            <i class="fas fa-info-circle" style="margin-right: 8px;"></i>Role Permissions
        </h4>
        <ul style="font-size: 13px; color: var(--info-text); line-height: 1.8;">
            <li><strong>Super Admin:</strong> Full access - can manage all users, settings, and content</li>
            <li><strong>Admin:</strong> Can manage content and view activity logs, but cannot manage Super Admins</li>
            <li><strong>Editor:</strong> Can only edit content (Gallery, Notices, Test Links, Trade Pages)</li>
        </ul>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
