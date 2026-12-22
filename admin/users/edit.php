<?php
/**
 * Admin Users - Edit
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

$id = get('id');
if (!$id) {
    setFlash('error', 'Invalid user ID');
    redirect('/admin/users/index.php');
}

// Can only edit yourself or if super_admin
if ($id != getAdminId() && !isSuperAdmin()) {
    setFlash('error', 'You can only edit your own profile');
    redirect('/admin/users/index.php');
}

$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
$stmt->execute([$id]);
$admin = $stmt->fetch();

if (!$admin) {
    setFlash('error', 'User not found');
    redirect('/admin/users/index.php');
}

$pageTitle = 'Edit Admin User';
$breadcrumb = ['Users' => '/admin/users/index.php', 'Edit' => null];

$errors = [];
$formData = [
    'username' => $admin['username'],
    'full_name' => $admin['full_name'],
    'email' => $admin['email'],
    'role' => $admin['role'],
    'is_active' => $admin['is_active']
];

if (isPost()) {
    if (!verifyCSRFToken(post('csrf_token'))) {
        $errors[] = 'Invalid request.';
    } else {
        $formData = [
            'username' => trim(post('username', '')),
            'full_name' => trim(post('full_name', '')),
            'email' => trim(post('email', '')),
            'password' => post('password', ''),
            'role' => isSuperAdmin() ? post('role', $admin['role']) : $admin['role'],
            'is_active' => isSuperAdmin() ? (post('is_active') ? 1 : 0) : $admin['is_active']
        ];

        if (empty($formData['username'])) $errors[] = 'Username is required';
        if (!empty($formData['password']) && strlen($formData['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }

        if (empty($errors)) {
            $result = updateAdmin($id, $formData);
            if ($result['success']) {
                // Update session if editing self
                if ($id == getAdminId()) {
                    $_SESSION['admin_username'] = $formData['username'];
                    $_SESSION['admin_fullname'] = $formData['full_name'] ?: $formData['username'];
                }
                setFlash('success', 'User updated successfully!');
                redirect('/admin/users/index.php');
            } else {
                $errors[] = $result['error'];
            }
        }
    }
}

require_once __DIR__ . '/../includes/admin-header.php';
?>

<!-- Form Card -->
<div class="form-container">
    <div class="card">
        <div class="card-body">
            <?php if (!empty($errors)): ?>
                <div class="error-box mb-6">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= h($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <?= csrfField() ?>

                <!-- Username -->
                <div class="form-group">
                    <label class="form-label">Username <span class="required">*</span></label>
                    <input type="text" name="username" required value="<?= h($formData['username']) ?>" class="form-input">
                </div>

                <!-- Full Name -->
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" value="<?= h($formData['full_name']) ?>" class="form-input">
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?= h($formData['email']) ?>" class="form-input">
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">New Password <span class="text-muted">(leave blank to keep current)</span></label>
                    <input type="password" name="password" minlength="6" class="form-input" placeholder="Enter new password">
                </div>

                <?php if (isSuperAdmin()): ?>
                <!-- Role -->
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="editor" <?= $formData['role'] === 'editor' ? 'selected' : '' ?>>Editor</option>
                        <option value="admin" <?= $formData['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="super_admin" <?= $formData['role'] === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                    </select>
                </div>

                <!-- Active Status -->
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" <?= $formData['is_active'] ? 'checked' : '' ?>>
                        <span>Active (can login)</span>
                    </label>
                </div>
                <?php endif; ?>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update User
                    </button>
                    <a href="/admin/users/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
