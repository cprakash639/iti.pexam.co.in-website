<?php
/**
 * Editor Permissions Management
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Manage Permissions';
$breadcrumb = ['Users' => '/admin/users/index.php', 'Permissions' => null];

require_once __DIR__ . '/../includes/admin-header.php';
requireRole('super_admin');

$pdo = getDBConnection();

// Get admin ID from query string
$adminId = get('id');
if (!$adminId) {
    setFlash('error', 'Admin user ID is required.');
    redirect('/admin/users/index.php');
}

// Get admin details
$stmt = $pdo->prepare("SELECT id, username, full_name, role FROM admin_users WHERE id = ?");
$stmt->execute([$adminId]);
$admin = $stmt->fetch();

if (!$admin) {
    setFlash('error', 'Admin user not found.');
    redirect('/admin/users/index.php');
}

// Only show permissions for editors
if ($admin['role'] !== 'editor') {
    setFlash('info', 'Permission management is only available for Editor users. Super Admins and Admins have full access.');
    redirect('/admin/users/index.php');
}

// Handle form submission
if (isPost()) {
    validateCSRF();

    $permissions = [];
    $modules = getManageableModules();

    foreach (array_keys($modules) as $module) {
        $permissions[$module] = [
            'can_view' => true, // Editors can always view
            'can_edit' => isset($_POST['can_edit'][$module]),
            'can_delete' => isset($_POST['can_delete'][$module])
        ];
    }

    if (updateAdminPermissions($adminId, $permissions)) {
        setFlash('success', 'Permissions updated successfully.');
    } else {
        setFlash('error', 'Failed to update permissions.');
    }

    redirect('/admin/users/permissions.php?id=' . $adminId);
}

// Get current permissions
$currentPermissions = getAdminPermissions($adminId);
$modules = getManageableModules();
?>

<style>
/* Permissions Page Styles */
.permissions-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}

.permissions-header-text p {
    color: var(--text-secondary);
    font-size: 14px;
}

.permissions-header-text strong {
    color: var(--text-primary);
}

/* Permissions Card */
.permissions-card {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.permissions-card-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border-color);
}

.permissions-card-title {
    font-size: 17px;
    font-weight: 600;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.permissions-card-title i {
    color: var(--primary-600);
}

.permissions-card-desc {
    font-size: 13px;
    color: var(--text-secondary);
}

.permissions-card-desc span {
    color: var(--primary-600);
}

/* Permissions Table */
.permissions-table {
    width: 100%;
    border-collapse: collapse;
}

.permissions-table th {
    padding: 14px 24px;
    text-align: left;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-secondary);
    background: var(--bg-page);
    border-bottom: 1px solid var(--border-color);
}

.permissions-table th:not(:first-child) {
    text-align: center;
}

.permissions-table th i {
    margin-right: 6px;
}

.permissions-table td {
    padding: 14px 24px;
    border-bottom: 1px solid var(--border-color);
}

.permissions-table td:not(:first-child) {
    text-align: center;
}

.permissions-table tr:hover {
    background: var(--bg-page);
}

.permissions-table tr:last-child td {
    border-bottom: none;
}

/* Module Cell */
.module-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.module-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.module-icon.gallery { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
.module-icon.categories { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }
.module-icon.notices { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
.module-icon.test_links { background: rgba(249, 115, 22, 0.1); color: #f97316; }
.module-icon.trade_pages { background: rgba(20, 184, 166, 0.1); color: #14b8a6; }
.module-icon.sliders { background: rgba(236, 72, 153, 0.1); color: #ec4899; }
.module-icon.settings { background: rgba(107, 114, 128, 0.1); color: #6b7280; }

.module-name {
    font-weight: 500;
    color: var(--text-primary);
}

/* Always Badge */
.always-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 12px;
    background: var(--success-bg);
    color: var(--success-text);
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

/* Checkbox Style */
.permission-checkbox {
    width: 22px;
    height: 22px;
    accent-color: var(--primary-600);
    cursor: pointer;
}

.permission-checkbox.delete {
    accent-color: var(--error-border);
}

/* Permissions Footer */
.permissions-footer {
    padding: 16px 24px;
    background: var(--bg-page);
    border-top: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.permissions-footer-note {
    font-size: 13px;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Quick Actions Card */
.quick-actions-card {
    margin-top: 24px;
    background: var(--info-bg);
    border: 1px solid var(--info-border);
    border-radius: 10px;
    padding: 20px;
}

.quick-actions-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--info-text);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.quick-actions-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.quick-action-btn {
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 13px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.15s ease;
}

.quick-action-btn.edit-enable {
    background: rgba(59, 130, 246, 0.15);
    color: #3b82f6;
}

.quick-action-btn.edit-enable:hover {
    background: rgba(59, 130, 246, 0.25);
}

.quick-action-btn.edit-disable {
    background: rgba(107, 114, 128, 0.15);
    color: #6b7280;
}

.quick-action-btn.edit-disable:hover {
    background: rgba(107, 114, 128, 0.25);
}

.quick-action-btn.delete-enable {
    background: rgba(239, 68, 68, 0.15);
    color: #ef4444;
}

.quick-action-btn.delete-enable:hover {
    background: rgba(239, 68, 68, 0.25);
}

.quick-action-btn.delete-disable {
    background: rgba(107, 114, 128, 0.15);
    color: #6b7280;
}

.quick-action-btn.delete-disable:hover {
    background: rgba(107, 114, 128, 0.25);
}
</style>

<div class="permissions-header">
    <div class="permissions-header-text">
        <p>Manage what <strong><?= h($admin['full_name'] ?: $admin['username']) ?></strong> can edit or delete</p>
    </div>
    <a href="/admin/users/index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

<form method="POST" class="permissions-card">
    <?= csrfField() ?>

    <div class="permissions-card-header">
        <h3 class="permissions-card-title">
            <i class="fas fa-user-shield"></i>
            Permissions for: <?= h($admin['full_name'] ?: $admin['username']) ?>
        </h3>
        <p class="permissions-card-desc">
            Select which modules this editor can edit or delete content in.
            <span>All editors can view all content by default.</span>
        </p>
    </div>

    <div style="overflow-x: auto;">
        <table class="permissions-table">
            <thead>
                <tr>
                    <th>Module</th>
                    <th><i class="fas fa-eye"></i> Can View</th>
                    <th><i class="fas fa-edit"></i> Can Edit</th>
                    <th><i class="fas fa-trash"></i> Can Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modules as $key => $label): ?>
                <?php $perms = $currentPermissions[$key] ?? ['can_view' => true, 'can_edit' => false, 'can_delete' => false]; ?>
                <tr>
                    <td>
                        <div class="module-cell">
                            <?php
                            $icons = [
                                'gallery' => 'fa-images',
                                'categories' => 'fa-folder',
                                'notices' => 'fa-bell',
                                'test_links' => 'fa-link',
                                'trade_pages' => 'fa-file-alt',
                                'sliders' => 'fa-image',
                                'settings' => 'fa-cog'
                            ];
                            $icon = $icons[$key] ?? 'fa-folder';
                            ?>
                            <div class="module-icon <?= $key ?>">
                                <i class="fas <?= $icon ?>"></i>
                            </div>
                            <span class="module-name"><?= h($label) ?></span>
                        </div>
                    </td>
                    <td>
                        <span class="always-badge">
                            <i class="fas fa-check"></i> Always
                        </span>
                    </td>
                    <td>
                        <input type="checkbox"
                               name="can_edit[<?= $key ?>]"
                               value="1"
                               <?= $perms['can_edit'] ? 'checked' : '' ?>
                               class="permission-checkbox">
                    </td>
                    <td>
                        <input type="checkbox"
                               name="can_delete[<?= $key ?>]"
                               value="1"
                               <?= $perms['can_delete'] ? 'checked' : '' ?>
                               class="permission-checkbox delete">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="permissions-footer">
        <div class="permissions-footer-note">
            <i class="fas fa-info-circle"></i>
            Changes take effect immediately upon saving.
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save Permissions
        </button>
    </div>
</form>

<!-- Quick Actions -->
<div class="quick-actions-card">
    <h4 class="quick-actions-title">
        <i class="fas fa-lightbulb"></i> Quick Actions
    </h4>
    <div class="quick-actions-btns">
        <button type="button" onclick="selectAll('can_edit')" class="quick-action-btn edit-enable">
            <i class="fas fa-check-double"></i> Enable All Edit
        </button>
        <button type="button" onclick="deselectAll('can_edit')" class="quick-action-btn edit-disable">
            <i class="fas fa-times"></i> Disable All Edit
        </button>
        <button type="button" onclick="selectAll('can_delete')" class="quick-action-btn delete-enable">
            <i class="fas fa-check-double"></i> Enable All Delete
        </button>
        <button type="button" onclick="deselectAll('can_delete')" class="quick-action-btn delete-disable">
            <i class="fas fa-times"></i> Disable All Delete
        </button>
    </div>
</div>

<script>
function selectAll(type) {
    document.querySelectorAll(`input[name^="${type}"]`).forEach(cb => cb.checked = true);
}
function deselectAll(type) {
    document.querySelectorAll(`input[name^="${type}"]`).forEach(cb => cb.checked = false);
}
</script>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
