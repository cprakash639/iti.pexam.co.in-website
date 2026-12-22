<?php
/**
 * Trade Pages Management - Edit
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

$id = get('id');
if (!$id) {
    setFlash('error', 'Invalid trade page ID');
    redirect('/admin/trade-pages/index.php');
}

// Fetch existing trade page
$stmt = $pdo->prepare("SELECT * FROM trade_pages WHERE id = ?");
$stmt->execute([$id]);
$tradePage = $stmt->fetch();

if (!$tradePage) {
    setFlash('error', 'Trade page not found');
    redirect('/admin/trade-pages/index.php');
}

$pageTitle = 'Edit Trade Page';
$breadcrumb = ['Trade Pages' => '/admin/trade-pages/index.php', 'Edit' => null];

$errors = [];
$formData = [
    'trade_name' => $tradePage['trade_name'],
    'trade_slug' => $tradePage['trade_slug'],
    'header_title' => $tradePage['header_title'],
    'header_subtitle' => $tradePage['header_subtitle'],
    'intro_text' => $tradePage['intro_text'],
    'is_active' => $tradePage['is_active']
];

if (isPost()) {
    if (!verifyCSRFToken(post('csrf_token'))) {
        $errors[] = 'Invalid request.';
    } else {
        $formData = [
            'trade_name' => trim(post('trade_name', '')),
            'trade_slug' => trim(post('trade_slug', '')) ?: slugify(trim(post('trade_name', ''))),
            'header_title' => trim(post('header_title', '')),
            'header_subtitle' => trim(post('header_subtitle', '')),
            'intro_text' => trim(post('intro_text', '')),
            'is_active' => post('is_active') ? 1 : 0
        ];

        if (empty($formData['trade_name'])) $errors[] = 'Trade name is required';
        if (empty($formData['header_title'])) $errors[] = 'Header title is required';

        // Check for duplicate slug (excluding current record)
        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM trade_pages WHERE trade_slug = ? AND id != ?");
            $stmt->execute([$formData['trade_slug'], $id]);
            if ($stmt->fetch()) {
                $errors[] = 'A trade page with this slug already exists';
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("
                UPDATE trade_pages
                SET trade_name = ?, trade_slug = ?, header_title = ?, header_subtitle = ?, intro_text = ?, is_active = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([
                $formData['trade_name'],
                $formData['trade_slug'],
                $formData['header_title'],
                $formData['header_subtitle'],
                $formData['intro_text'],
                $formData['is_active'],
                $id
            ]);

            logActivity('update', 'trade_pages', $id, $formData['trade_name']);

            setFlash('success', 'Trade page updated successfully!');
            redirect('/admin/trade-pages/index.php');
        }
    }
}

require_once __DIR__ . '/../includes/admin-header.php';
?>

<!-- Form Card -->
<div class="form-container" style="max-width: 800px;">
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

                <div class="form-grid">
                    <!-- Trade Name -->
                    <div class="form-group">
                        <label class="form-label">Trade Name <span class="required">*</span></label>
                        <input type="text" name="trade_name" required value="<?= h($formData['trade_name']) ?>"
                               class="form-input" placeholder="e.g., ICTSM">
                    </div>

                    <!-- Trade Slug -->
                    <div class="form-group">
                        <label class="form-label">Trade Slug</label>
                        <input type="text" name="trade_slug" value="<?= h($formData['trade_slug']) ?>"
                               class="form-input" style="background: var(--bg-page);">
                        <p class="form-hint">URL: /ictsm/ictsmintro.php?trade=<strong><?= h($formData['trade_slug']) ?></strong></p>
                    </div>
                </div>

                <!-- Header Title -->
                <div class="form-group">
                    <label class="form-label">Header Title <span class="required">*</span></label>
                    <input type="text" name="header_title" required value="<?= h($formData['header_title']) ?>"
                           class="form-input">
                </div>

                <!-- Header Subtitle -->
                <div class="form-group">
                    <label class="form-label">Header Subtitle</label>
                    <input type="text" name="header_subtitle" value="<?= h($formData['header_subtitle']) ?>"
                           class="form-input">
                </div>

                <!-- Introduction Text -->
                <div class="form-group">
                    <label class="form-label">Introduction Text</label>
                    <textarea name="intro_text" rows="4" class="form-textarea"><?= h($formData['intro_text']) ?></textarea>
                </div>

                <!-- Active Status -->
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" <?= $formData['is_active'] ? 'checked' : '' ?>>
                        <span>Active (visible on website)</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Trade Page
                    </button>
                    <a href="/admin/trade-pages/content.php?id=<?= $id ?>" class="btn btn-secondary" style="background: var(--success-border); color: white;">
                        <i class="fas fa-cog"></i> Manage Content
                    </a>
                    <a href="/admin/trade-pages/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Section -->
    <div class="card mt-6" style="border-color: var(--error-border);">
        <div class="card-body">
            <h3 style="color: var(--error-border); font-weight: 600; margin-bottom: 8px;">
                <i class="fas fa-exclamation-triangle"></i> Danger Zone
            </h3>
            <p class="text-muted" style="margin-bottom: 16px;">Deleting this trade page will also remove all its year content and info boxes.</p>
            <form method="POST" action="/admin/trade-pages/delete.php" onsubmit="return confirm('Are you sure you want to delete this trade page? This cannot be undone.');">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= $id ?>">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete Trade Page
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
