<?php
/**
 * Trade Pages Management - Add
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Add Trade Page';
$breadcrumb = ['Trade Pages' => '/admin/trade-pages/index.php', 'Add' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

$errors = [];
$formData = [
    'trade_name' => '',
    'trade_slug' => '',
    'header_title' => '',
    'header_subtitle' => 'NCVT',
    'intro_text' => '',
    'is_active' => 1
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

        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM trade_pages WHERE trade_slug = ?");
            $stmt->execute([$formData['trade_slug']]);
            if ($stmt->fetch()) {
                $errors[] = 'A trade page with this slug already exists';
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("
                INSERT INTO trade_pages (trade_name, trade_slug, header_title, header_subtitle, intro_text, is_active)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $formData['trade_name'],
                $formData['trade_slug'],
                $formData['header_title'],
                $formData['header_subtitle'],
                $formData['intro_text'],
                $formData['is_active']
            ]);

            $pageId = $pdo->lastInsertId();
            logActivity('create', 'trade_pages', $pageId, $formData['trade_name']);

            setFlash('success', 'Trade page created! Now add year content and info boxes.');
            redirect('/admin/trade-pages/content.php?id=' . $pageId);
        }
    }
}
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
                               class="form-input" placeholder="auto-generated" style="background: var(--bg-page);">
                    </div>
                </div>

                <!-- Header Title -->
                <div class="form-group">
                    <label class="form-label">Header Title <span class="required">*</span></label>
                    <input type="text" name="header_title" required value="<?= h($formData['header_title']) ?>"
                           class="form-input" placeholder="e.g., Information & Communication Technology System Maintenance (ICTSM)">
                </div>

                <!-- Header Subtitle -->
                <div class="form-group">
                    <label class="form-label">Header Subtitle</label>
                    <input type="text" name="header_subtitle" value="<?= h($formData['header_subtitle']) ?>"
                           class="form-input" placeholder="e.g., NCVT">
                </div>

                <!-- Introduction Text -->
                <div class="form-group">
                    <label class="form-label">Introduction Text</label>
                    <textarea name="intro_text" rows="4" class="form-textarea"
                              placeholder="Brief description of the trade..."><?= h($formData['intro_text']) ?></textarea>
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
                        <i class="fas fa-save"></i> Create Trade Page
                    </button>
                    <a href="/admin/trade-pages/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
