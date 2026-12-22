<?php
/**
 * Authentication Functions
 * ITI Nawada Admin Panel
 * Updated: Multiple admins with roles & activity logging
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Require login - redirect to login page if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/admin/login.php');
    }

    // Check session timeout
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > ADMIN_SESSION_TIMEOUT) {
            logout();
            setFlash('warning', 'Session expired. Please login again.');
            redirect('/admin/login.php');
        }
    }
    $_SESSION['last_activity'] = time();
}

/**
 * Require specific role(s)
 * @param array|string $allowedRoles
 */
function requireRole($allowedRoles) {
    requireLogin();

    if (is_string($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }

    if (!in_array(getAdminRole(), $allowedRoles)) {
        setFlash('error', 'You do not have permission to access this page.');
        redirect('/admin/index.php');
    }
}

/**
 * Check if current admin has specific role
 * @param string $role
 * @return bool
 */
function hasRole($role) {
    return getAdminRole() === $role;
}

/**
 * Check if current admin is super_admin
 * @return bool
 */
function isSuperAdmin() {
    return getAdminRole() === 'super_admin';
}

/**
 * Check if current admin can manage users
 * @return bool
 */
function canManageUsers() {
    return in_array(getAdminRole(), ['super_admin', 'admin']);
}

/**
 * Attempt to login user
 * @param string $username
 * @param string $password
 * @return bool
 */
function login($username, $password) {
    $pdo = getDBConnection();

    $stmt = $pdo->prepare("SELECT id, username, full_name, password, role, is_active FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        return false;
    }

    // Check if account is active
    if (!$user['is_active']) {
        return false;
    }

    if (password_verify($password, $user['password'])) {
        // Regenerate session ID for security
        session_regenerate_id(true);

        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_fullname'] = $user['full_name'] ?: $user['username'];
        $_SESSION['admin_role'] = $user['role'];
        $_SESSION['last_activity'] = time();

        // Update last login time
        $updateStmt = $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
        $updateStmt->execute([$user['id']]);

        // Log login activity
        logActivity('login', 'auth', null, 'User logged in');

        return true;
    }

    return false;
}

/**
 * Logout user and destroy session
 */
function logout() {
    // Log logout before destroying session
    if (isLoggedIn()) {
        logActivity('logout', 'auth', null, 'User logged out');
    }

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    session_destroy();
}

/**
 * Get current admin username
 * @return string|null
 */
function getAdminUsername() {
    return $_SESSION['admin_username'] ?? null;
}

/**
 * Get current admin full name
 * @return string|null
 */
function getAdminFullname() {
    return $_SESSION['admin_fullname'] ?? $_SESSION['admin_username'] ?? null;
}

/**
 * Get current admin ID
 * @return int|null
 */
function getAdminId() {
    return $_SESSION['admin_id'] ?? null;
}

/**
 * Get current admin role
 * @return string|null
 */
function getAdminRole() {
    return $_SESSION['admin_role'] ?? null;
}

/**
 * Get role display name
 * @param string $role
 * @return string
 */
function getRoleDisplayName($role) {
    $roles = [
        'super_admin' => 'Super Admin',
        'admin' => 'Admin',
        'editor' => 'Editor'
    ];
    return $roles[$role] ?? $role;
}

/**
 * Change admin password
 * @param int $adminId
 * @param string $currentPassword
 * @param string $newPassword
 * @return array ['success' => bool, 'error' => string|null]
 */
function changePassword($adminId, $currentPassword, $newPassword) {
    $pdo = getDBConnection();

    // Verify current password
    $stmt = $pdo->prepare("SELECT password FROM admin_users WHERE id = ?");
    $stmt->execute([$adminId]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'error' => 'Current password is incorrect'];
    }

    // Validate new password
    if (strlen($newPassword) < 6) {
        return ['success' => false, 'error' => 'New password must be at least 6 characters'];
    }

    // Update password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $updateStmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
    $updateStmt->execute([$hashedPassword, $adminId]);

    // Log password change
    logActivity('update', 'admin_users', $adminId, 'Password changed');

    return ['success' => true, 'error' => null];
}

/**
 * Log admin activity
 * @param string $actionType create|update|delete|login|logout
 * @param string $module Module name (notices, gallery, test_links, etc.)
 * @param int|null $itemId ID of the affected item
 * @param string|null $itemTitle Title/name of the affected item
 * @param mixed $oldValue Previous value (for updates)
 * @param mixed $newValue New value (for updates)
 */
function logActivity($actionType, $module, $itemId = null, $itemTitle = null, $oldValue = null, $newValue = null) {
    if (!isLoggedIn()) {
        return;
    }

    try {
        $pdo = getDBConnection();

        $stmt = $pdo->prepare("
            INSERT INTO activity_logs
            (admin_id, admin_username, admin_fullname, action_type, module, item_id, item_title, old_value, new_value, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            getAdminId(),
            getAdminUsername(),
            getAdminFullname(),
            $actionType,
            $module,
            $itemId,
            $itemTitle,
            is_array($oldValue) ? json_encode($oldValue) : $oldValue,
            is_array($newValue) ? json_encode($newValue) : $newValue,
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
        ]);
    } catch (Exception $e) {
        // Silently fail - don't break the app if logging fails
        error_log("Activity log failed: " . $e->getMessage());
    }
}

/**
 * Get all admin users
 * @return array
 */
function getAllAdmins() {
    $pdo = getDBConnection();
    return $pdo->query("SELECT id, username, full_name, email, role, is_active, last_login, created_at FROM admin_users ORDER BY created_at DESC")->fetchAll();
}

/**
 * Create new admin user
 * @param array $data
 * @return array ['success' => bool, 'error' => string|null, 'id' => int|null]
 */
function createAdmin($data) {
    $pdo = getDBConnection();

    // Check if username exists
    $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = ?");
    $stmt->execute([$data['username']]);
    if ($stmt->fetch()) {
        return ['success' => false, 'error' => 'Username already exists'];
    }

    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO admin_users (username, full_name, password, email, role, is_active)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $data['username'],
        $data['full_name'],
        $hashedPassword,
        $data['email'],
        $data['role'],
        $data['is_active'] ?? 1
    ]);

    $newId = $pdo->lastInsertId();

    // Log activity
    logActivity('create', 'admin_users', $newId, $data['username']);

    return ['success' => true, 'error' => null, 'id' => $newId];
}

/**
 * Update admin user
 * @param int $id
 * @param array $data
 * @return array ['success' => bool, 'error' => string|null]
 */
function updateAdmin($id, $data) {
    $pdo = getDBConnection();

    // Check if username exists for other user
    $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = ? AND id != ?");
    $stmt->execute([$data['username'], $id]);
    if ($stmt->fetch()) {
        return ['success' => false, 'error' => 'Username already exists'];
    }

    // Build update query
    $fields = "username = ?, full_name = ?, email = ?, role = ?, is_active = ?";
    $params = [$data['username'], $data['full_name'], $data['email'], $data['role'], $data['is_active'] ?? 1];

    // If password provided, update it too
    if (!empty($data['password'])) {
        $fields .= ", password = ?";
        $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
    }

    $params[] = $id;

    $stmt = $pdo->prepare("UPDATE admin_users SET $fields WHERE id = ?");
    $stmt->execute($params);

    // Log activity
    logActivity('update', 'admin_users', $id, $data['username']);

    return ['success' => true, 'error' => null];
}

/**
 * Delete admin user
 * @param int $id
 * @return array ['success' => bool, 'error' => string|null]
 */
function deleteAdmin($id) {
    // Prevent deleting yourself
    if ($id == getAdminId()) {
        return ['success' => false, 'error' => 'You cannot delete your own account'];
    }

    $pdo = getDBConnection();

    // Get username for logging
    $stmt = $pdo->prepare("SELECT username FROM admin_users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['success' => false, 'error' => 'User not found'];
    }

    // Delete user
    $stmt = $pdo->prepare("DELETE FROM admin_users WHERE id = ?");
    $stmt->execute([$id]);

    // Log activity
    logActivity('delete', 'admin_users', $id, $user['username']);

    return ['success' => true, 'error' => null];
}

// =============================================
// PERMISSION MANAGEMENT FUNCTIONS
// =============================================

/**
 * Available modules for permission control
 */
function getManageableModules() {
    return [
        'gallery' => 'Gallery Images',
        'categories' => 'Gallery Categories',
        'notices' => 'Notices',
        'test_links' => 'Test Links',
        'trade_pages' => 'Trade Pages',
        'sliders' => 'Homepage Sliders',
        'settings' => 'Site Settings'
    ];
}

/**
 * Check if current user can view a module
 * @param string $module
 * @return bool
 */
function canViewModule($module) {
    // Super admins and admins can view everything
    if (isSuperAdmin() || hasRole('admin')) {
        return true;
    }

    // Editors can view all modules by default (read-only mode for restricted)
    if (hasRole('editor')) {
        return true;
    }

    return false;
}

/**
 * Check if current user can edit a module
 * @param string $module
 * @return bool
 */
function canEditModule($module) {
    // Super admins can edit everything
    if (isSuperAdmin()) {
        return true;
    }

    // Admins can edit content modules but not settings
    if (hasRole('admin')) {
        return $module !== 'settings';
    }

    // Editors need explicit permission
    if (hasRole('editor')) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT can_edit FROM editor_permissions WHERE admin_id = ? AND module = ?");
        $stmt->execute([getAdminId(), $module]);
        $permission = $stmt->fetch();

        return $permission && $permission['can_edit'];
    }

    return false;
}

/**
 * Check if current user can delete items in a module
 * @param string $module
 * @return bool
 */
function canDeleteModule($module) {
    // Super admins can delete everything
    if (isSuperAdmin()) {
        return true;
    }

    // Admins can delete in content modules
    if (hasRole('admin')) {
        return $module !== 'settings';
    }

    // Editors need explicit permission
    if (hasRole('editor')) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT can_delete FROM editor_permissions WHERE admin_id = ? AND module = ?");
        $stmt->execute([getAdminId(), $module]);
        $permission = $stmt->fetch();

        return $permission && $permission['can_delete'];
    }

    return false;
}

/**
 * Get all permissions for an admin user
 * @param int $adminId
 * @return array
 */
function getAdminPermissions($adminId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT module, can_view, can_edit, can_delete FROM editor_permissions WHERE admin_id = ?");
    $stmt->execute([$adminId]);
    $rows = $stmt->fetchAll();

    $permissions = [];
    foreach ($rows as $row) {
        $permissions[$row['module']] = [
            'can_view' => (bool)$row['can_view'],
            'can_edit' => (bool)$row['can_edit'],
            'can_delete' => (bool)$row['can_delete']
        ];
    }

    return $permissions;
}

/**
 * Update permissions for an admin user
 * @param int $adminId
 * @param array $permissions ['module' => ['can_view' => bool, 'can_edit' => bool, 'can_delete' => bool]]
 * @return bool
 */
function updateAdminPermissions($adminId, $permissions) {
    $pdo = getDBConnection();

    try {
        $pdo->beginTransaction();

        // Delete existing permissions
        $stmt = $pdo->prepare("DELETE FROM editor_permissions WHERE admin_id = ?");
        $stmt->execute([$adminId]);

        // Insert new permissions
        $stmt = $pdo->prepare("
            INSERT INTO editor_permissions (admin_id, module, can_view, can_edit, can_delete)
            VALUES (?, ?, ?, ?, ?)
        ");

        foreach ($permissions as $module => $perms) {
            $stmt->execute([
                $adminId,
                $module,
                isset($perms['can_view']) ? (int)$perms['can_view'] : 1,
                isset($perms['can_edit']) ? (int)$perms['can_edit'] : 0,
                isset($perms['can_delete']) ? (int)$perms['can_delete'] : 0
            ]);
        }

        $pdo->commit();

        // Log activity
        logActivity('update', 'editor_permissions', $adminId, 'Permissions updated');

        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Permission update failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Initialize default permissions for a new editor
 * @param int $adminId
 */
function initializeEditorPermissions($adminId) {
    $modules = getManageableModules();
    $permissions = [];

    foreach (array_keys($modules) as $module) {
        $permissions[$module] = [
            'can_view' => true,
            'can_edit' => false,
            'can_delete' => false
        ];
    }

    updateAdminPermissions($adminId, $permissions);
}

/**
 * Require edit permission for a module
 * @param string $module
 */
function requireEditPermission($module) {
    requireLogin();

    if (!canEditModule($module)) {
        setFlash('error', 'You do not have permission to edit this content.');
        redirect('/admin/index.php');
    }
}

/**
 * Require delete permission for a module
 * @param string $module
 */
function requireDeletePermission($module) {
    requireLogin();

    if (!canDeleteModule($module)) {
        setFlash('error', 'You do not have permission to delete this content.');
        redirect('/admin/index.php');
    }
}
