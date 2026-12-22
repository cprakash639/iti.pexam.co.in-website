<?php
/**
 * Admin Users - Add New
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Add Admin User';
$breadcrumb = ['Users' => '/admin/users/index.php', 'Add' => null];

require_once __DIR__ . '/../includes/admin-header.php';
requireRole('super_admin');

$errors = [];
$formData = [
    'username' => '',
    'full_name' => '',
    'email' => '',
    'role' => 'editor',
    'is_active' => 1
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
            'role' => post('role', 'editor'),
            'is_active' => post('is_active') ? 1 : 0
        ];

        if (empty($formData['username'])) $errors[] = 'Username is required';
        if (empty($formData['password'])) $errors[] = 'Password is required';
        if (strlen($formData['password']) < 6) $errors[] = 'Password must be at least 6 characters';

        if (empty($errors)) {
            $result = createAdmin($formData);
            if ($result['success']) {
                setFlash('success', 'Admin user created successfully!');
                redirect('/admin/users/index.php');
            } else {
                $errors[] = $result['error'];
            }
        }
    }
}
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
                    <input type="text" name="username" required value="<?= h($formData['username']) ?>"
                           class="form-input" placeholder="e.g., john_doe">
                </div>

                <!-- Full Name -->
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" value="<?= h($formData['full_name']) ?>"
                           class="form-input" placeholder="e.g., John Doe">
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?= h($formData['email']) ?>"
                           class="form-input" placeholder="e.g., john@example.com">
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">Password <span class="required">*</span></label>
                    <input type="password" name="password" required minlength="6"
                           class="form-input" placeholder="Minimum 6 characters">
                </div>

                <!-- Role -->
                <div class="form-group">
                    <label class="form-label">Role <span class="required">*</span></label>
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

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Create Admin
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
