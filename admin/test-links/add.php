<?php
/**
 * Test Links Management - Add
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Add Test Link';
$breadcrumb = ['Test Links' => '/admin/test-links/index.php', 'Add' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

$errors = [];
$formData = [
    'trade_name' => '',
    'trade_slug' => '',
    'year' => '1st',
    'test_link' => '',
    'description' => 'Trade Theory & MCQ Tests',
    'display_order' => 0,
    'is_active' => 1
];

if (isPost()) {
    if (!verifyCSRFToken(post('csrf_token'))) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $formData = [
            'trade_name' => trim(post('trade_name', '')),
            'trade_slug' => trim(post('trade_slug', '')) ?: slugify(trim(post('trade_name', ''))),
            'year' => post('year', '1st'),
            'test_link' => trim(post('test_link', '')),
            'description' => trim(post('description', '')),
            'display_order' => (int) post('display_order', 0),
            'is_active' => post('is_active') ? 1 : 0
        ];

        // Validation
        if (empty($formData['trade_name'])) {
            $errors[] = 'Trade name is required';
        }
        if (empty($formData['test_link'])) {
            $errors[] = 'Test link is required';
        }

        // Check for duplicate trade+year
        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM test_links WHERE trade_slug = ? AND year = ?");
            $stmt->execute([$formData['trade_slug'], $formData['year']]);
            if ($stmt->fetch()) {
                $errors[] = 'A test link for this trade and year already exists';
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("
                INSERT INTO test_links (trade_name, trade_slug, year, test_link, description, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $formData['trade_name'],
                $formData['trade_slug'],
                $formData['year'],
                $formData['test_link'],
                $formData['description'],
                $formData['display_order'],
                $formData['is_active']
            ]);

            logActivity('create', 'test_links', $pdo->lastInsertId(), $formData['trade_name'] . ' (' . $formData['year'] . ' Year)');

            setFlash('success', 'Test link added successfully!');
            redirect('/admin/test-links/index.php');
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

                <div class="form-grid">
                    <!-- Trade Name -->
                    <div class="form-group">
                        <label for="trade_name" class="form-label">
                            Trade Name <span class="required">*</span>
                        </label>
                        <input type="text" name="trade_name" id="trade_name" required
                               value="<?= h($formData['trade_name']) ?>"
                               class="form-input"
                               placeholder="e.g., Electrician">
                    </div>

                    <!-- Year -->
                    <div class="form-group">
                        <label for="year" class="form-label">
                            Year <span class="required">*</span>
                        </label>
                        <select name="year" id="year" required class="form-select">
                            <option value="1st" <?= $formData['year'] === '1st' ? 'selected' : '' ?>>1st Year</option>
                            <option value="2nd" <?= $formData['year'] === '2nd' ? 'selected' : '' ?>>2nd Year</option>
                        </select>
                    </div>
                </div>

                <!-- Test Link -->
                <div class="form-group">
                    <label for="test_link" class="form-label">
                        Test Link URL <span class="required">*</span>
                    </label>
                    <input type="url" name="test_link" id="test_link" required
                           value="<?= h($formData['test_link']) ?>"
                           class="form-input"
                           placeholder="https://example.com/test/electrician.html">
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="form-label">
                        Description
                    </label>
                    <input type="text" name="description" id="description"
                           value="<?= h($formData['description']) ?>"
                           class="form-input"
                           placeholder="Trade Theory & MCQ Tests">
                </div>

                <div class="form-grid">
                    <!-- Display Order -->
                    <div class="form-group">
                        <label for="display_order" class="form-label">
                            Display Order
                        </label>
                        <input type="number" name="display_order" id="display_order"
                               value="<?= h($formData['display_order']) ?>"
                               class="form-input">
                    </div>

                    <!-- Trade Slug -->
                    <div class="form-group">
                        <label for="trade_slug" class="form-label">
                            Trade Slug <span class="text-muted">(auto-generated)</span>
                        </label>
                        <input type="text" name="trade_slug" id="trade_slug"
                               value="<?= h($formData['trade_slug']) ?>"
                               class="form-input"
                               placeholder="electrician"
                               style="background: var(--bg-page);">
                    </div>
                </div>

                <!-- Active Status -->
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                               <?= $formData['is_active'] ? 'checked' : '' ?>>
                        <span>Active (visible on test portal)</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Test Link
                    </button>
                    <a href="/admin/test-links/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
