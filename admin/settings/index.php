<?php
/**
 * Site Settings Management
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Site Settings';
$breadcrumb = ['Settings' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

// Only super admin can modify settings
$canEdit = isSuperAdmin();

$pdo = getDBConnection();

// Get current category from query string
$currentCategory = get('category', 'general');

// Handle form submission
if (isPost() && $canEdit) {
    validateCSRF();

    $settings = post('settings', []);

    // Handle file uploads
    if (!empty($_FILES['settings_file']['name'])) {
        foreach ($_FILES['settings_file']['name'] as $key => $name) {
            if ($_FILES['settings_file']['error'][$key] === UPLOAD_ERR_OK) {
                $file = [
                    'name' => $_FILES['settings_file']['name'][$key],
                    'type' => $_FILES['settings_file']['type'][$key],
                    'tmp_name' => $_FILES['settings_file']['tmp_name'][$key],
                    'error' => $_FILES['settings_file']['error'][$key],
                    'size' => $_FILES['settings_file']['size'][$key]
                ];
                
                $uploadDir = BASE_PATH . '/uploads/settings/';
                // Allow svgs and icons
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml', 'image/x-icon', 'image/vnd.microsoft.icon'];
                
                // Do not compress logos/favicons excessively, max 2MB
                $upload = uploadFile($file, $uploadDir, $allowedTypes, 2097152, false);
                
                if ($upload['success']) {
                    // Try to delete old file
                    if (!empty($settings[$key])) {
                        deleteFile($settings[$key]);
                    }
                    $settings[$key] = $upload['path'];
                } else {
                    setFlash('error', "Upload failed for {$key}: " . $upload['error']);
                    redirect('/admin/settings/index.php?category=' . $currentCategory);
                }
            }
        }
    }

    foreach ($settings as $key => $value) {
        $stmt = $pdo->prepare("UPDATE site_settings SET setting_value = ?, updated_at = NOW() WHERE setting_key = ?");
        $stmt->execute([$value, $key]);
    }

    logActivity('update', 'site_settings', null, 'Settings updated: ' . $currentCategory);
    setFlash('success', 'Settings saved successfully!');
    redirect('/admin/settings/index.php?category=' . $currentCategory);
}

// Fetch all settings grouped by category
$allSettings = $pdo->query("SELECT * FROM site_settings ORDER BY category, display_order")->fetchAll();

// Group settings by category
$settingsByCategory = [];
foreach ($allSettings as $setting) {
    $settingsByCategory[$setting['category']][] = $setting;
}

// Category labels
$categoryLabels = [
    'general' => ['icon' => 'fa-cog', 'label' => 'General'],
    'contact' => ['icon' => 'fa-phone', 'label' => 'Contact Info'],
    'social' => ['icon' => 'fa-share-alt', 'label' => 'Social Media'],
    'footer' => ['icon' => 'fa-shoe-prints', 'label' => 'Footer'],
    'seo' => ['icon' => 'fa-search', 'label' => 'SEO']
];
?>

<style>
/* Settings Layout */
.settings-layout {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 24px;
}

@media (max-width: 1024px) {
    .settings-layout {
        grid-template-columns: 1fr;
    }
}

/* Settings Sidebar */
.settings-sidebar {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    padding: 20px;
    height: fit-content;
    position: sticky;
    top: 24px;
}

.settings-sidebar h3 {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 16px;
}

.settings-nav {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.settings-nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 8px;
    color: var(--text-secondary);
    text-decoration: none;
    transition: all 0.15s ease;
}

.settings-nav-item:hover {
    background: var(--bg-page);
    color: var(--text-primary);
}

.settings-nav-item.active {
    background: var(--primary-600);
    color: white;
}

.settings-nav-item i {
    width: 20px;
    text-align: center;
}

.settings-divider {
    height: 1px;
    background: var(--border-color);
    margin: 16px 0;
}

/* Settings Content */
.settings-content {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.settings-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border-color);
    background: var(--bg-page);
}

.settings-header h2 {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 10px;
}

.settings-header h2 i {
    color: var(--primary-600);
}

.settings-form {
    padding: 24px;
}

.settings-group {
    margin-bottom: 24px;
}

.settings-group:last-child {
    margin-bottom: 0;
}

.settings-label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.settings-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    color: var(--text-primary);
    background: var(--bg-card);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.settings-input:focus {
    outline: none;
    border-color: var(--primary-600);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.settings-input:disabled {
    background: var(--bg-page);
    color: var(--text-secondary);
    cursor: not-allowed;
}

.settings-textarea {
    min-height: 100px;
    resize: vertical;
}

.settings-hint {
    font-size: 13px;
    color: var(--text-muted);
    margin-top: 6px;
}

.settings-checkbox {
    display: flex;
    align-items: center;
    gap: 10px;
}

.settings-checkbox input {
    width: 20px;
    height: 20px;
    border-radius: 4px;
    accent-color: var(--primary-600);
}

.settings-image-preview {
    margin-bottom: 8px;
}

.settings-image-preview img {
    height: 64px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

/* Settings Footer */
.settings-footer {
    padding: 16px 24px;
    background: var(--bg-page);
    border-top: 1px solid var(--border-color);
}

/* View Only Warning */
.view-only-warning {
    background: var(--warning-bg);
    border: 1px solid var(--warning-border);
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--warning-text);
}

.view-only-warning i {
    font-size: 18px;
}

/* Empty State */
.settings-empty {
    padding: 48px;
    text-align: center;
    color: var(--text-muted);
}

.settings-empty i {
    font-size: 48px;
    opacity: 0.5;
    margin-bottom: 16px;
}
</style>

<div class="settings-layout">
    <!-- Category Sidebar -->
    <div class="settings-sidebar">
        <h3>Categories</h3>
        <nav class="settings-nav">
            <?php foreach ($categoryLabels as $catKey => $catInfo): ?>
            <?php if (isset($settingsByCategory[$catKey])): ?>
            <a href="?category=<?= $catKey ?>"
               class="settings-nav-item <?= $currentCategory === $catKey ? 'active' : '' ?>">
                <i class="fas <?= $catInfo['icon'] ?>"></i>
                <span><?= $catInfo['label'] ?></span>
            </a>
            <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <div class="settings-divider"></div>

        <nav class="settings-nav">
            <a href="/admin/settings/sliders.php" class="settings-nav-item">
                <i class="fas fa-images"></i>
                <span>Homepage Sliders</span>
            </a>
            <a href="/admin/settings/sections.php" class="settings-nav-item">
                <i class="fas fa-columns"></i>
                <span>Homepage Sections</span>
            </a>
        </nav>
    </div>

    <!-- Settings Form -->
    <div>
        <?php if (!$canEdit): ?>
        <div class="view-only-warning">
            <i class="fas fa-lock"></i>
            <span>You have view-only access to settings. Only Super Admins can modify settings.</span>
        </div>
        <?php endif; ?>

        <div class="settings-content">
            <div class="settings-header">
                <h2>
                    <i class="fas <?= $categoryLabels[$currentCategory]['icon'] ?? 'fa-cog' ?>"></i>
                    <?= $categoryLabels[$currentCategory]['label'] ?? ucfirst($currentCategory) ?> Settings
                </h2>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>

                <div class="settings-form">
                    <?php if (isset($settingsByCategory[$currentCategory])): ?>
                        <?php foreach ($settingsByCategory[$currentCategory] as $setting): ?>
                        <div class="settings-group">
                            <label for="<?= $setting['setting_key'] ?>" class="settings-label">
                                <?= htmlspecialchars($setting['label'] ?: ucwords(str_replace('_', ' ', $setting['setting_key']))) ?>
                            </label>

                            <?php if ($setting['setting_type'] === 'textarea'): ?>
                                <textarea name="settings[<?= $setting['setting_key'] ?>]"
                                          id="<?= $setting['setting_key'] ?>"
                                          rows="4"
                                          <?= !$canEdit ? 'disabled' : '' ?>
                                          class="settings-input settings-textarea"><?= htmlspecialchars($setting['setting_value']) ?></textarea>
                            <?php elseif ($setting['setting_type'] === 'boolean'): ?>
                                <label class="settings-checkbox">
                                    <input type="checkbox"
                                           name="settings[<?= $setting['setting_key'] ?>]"
                                           value="1"
                                           <?= $setting['setting_value'] ? 'checked' : '' ?>
                                           <?= !$canEdit ? 'disabled' : '' ?>>
                                    <span>Enabled</span>
                                </label>
                            <?php elseif ($setting['setting_type'] === 'image'): ?>
                                <?php if ($setting['setting_value']): ?>
                                <div class="settings-image-preview">
                                    <img src="/<?= htmlspecialchars($setting['setting_value']) ?>" alt="Current">
                                </div>
                                <?php endif; ?>
                                <input type="file"
                                       name="settings_file[<?= $setting['setting_key'] ?>]"
                                       id="<?= $setting['setting_key'] ?>"
                                       <?= !$canEdit ? 'disabled' : '' ?>
                                       accept="image/*"
                                       class="settings-input">
                                <input type="hidden" name="settings[<?= $setting['setting_key'] ?>]" value="<?= htmlspecialchars($setting['setting_value']) ?>">
                            <?php else: ?>
                                <input type="text"
                                       name="settings[<?= $setting['setting_key'] ?>]"
                                       id="<?= $setting['setting_key'] ?>"
                                       value="<?= htmlspecialchars($setting['setting_value']) ?>"
                                       <?= !$canEdit ? 'disabled' : '' ?>
                                       class="settings-input">
                            <?php endif; ?>

                            <?php if ($setting['description']): ?>
                            <p class="settings-hint"><?= htmlspecialchars($setting['description']) ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="settings-empty">
                            <i class="fas fa-cog"></i>
                            <p>No settings found for this category.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($canEdit && isset($settingsByCategory[$currentCategory])): ?>
                <div class="settings-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
