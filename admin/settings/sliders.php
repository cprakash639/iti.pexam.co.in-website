<?php
/**
 * Homepage Sliders Management
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Homepage Sliders';
$breadcrumb = ['Settings' => '/admin/settings/index.php', 'Sliders' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

requireEditPermission('sliders');

$pdo = getDBConnection();

// Handle delete
if (isPost() && post('action') === 'delete') {
    validateCSRF();
    $id = post('id');

    $stmt = $pdo->prepare("SELECT image_path FROM homepage_sliders WHERE id = ?");
    $stmt->execute([$id]);
    $slider = $stmt->fetch();

    if ($slider) {
        deleteFile($slider['image_path']);
        $pdo->prepare("DELETE FROM homepage_sliders WHERE id = ?")->execute([$id]);
        logActivity('delete', 'homepage_sliders', $id, 'Slider deleted');
        setFlash('success', 'Slider deleted successfully.');
    }
    redirect('/admin/settings/sliders.php');
}

// Handle add/edit
if (isPost() && in_array(post('action'), ['add', 'edit'])) {
    validateCSRF();

    $id = post('id');
    $title = trim(post('title'));
    $subtitle = trim(post('subtitle'));
    $buttonText = trim(post('button_text'));
    $buttonLink = trim(post('button_link'));
    $displayOrder = (int)post('display_order', 0);
    $isActive = post('is_active') ? 1 : 0;

    $errors = [];

    $imagePath = post('current_image', '');

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = uploadFile($_FILES['image'], BASE_PATH . '/uploads/sliders/', ALLOWED_IMAGE_TYPES);
        if ($upload['success']) {
            if ($imagePath) {
                deleteFile($imagePath);
            }
            $imagePath = $upload['path'];
        } else {
            $errors[] = $upload['error'];
        }
    } elseif (post('action') === 'add' && empty($imagePath)) {
        $errors[] = 'Please upload a slider image';
    }

    if (empty($errors)) {
        if (post('action') === 'add') {
            $stmt = $pdo->prepare("
                INSERT INTO homepage_sliders (title, subtitle, image_path, button_text, button_link, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $subtitle, $imagePath, $buttonText, $buttonLink, $displayOrder, $isActive]);
            logActivity('create', 'homepage_sliders', $pdo->lastInsertId(), $title);
            setFlash('success', 'Slider added successfully!');
        } else {
            $stmt = $pdo->prepare("
                UPDATE homepage_sliders
                SET title = ?, subtitle = ?, image_path = ?, button_text = ?, button_link = ?, display_order = ?, is_active = ?
                WHERE id = ?
            ");
            $stmt->execute([$title, $subtitle, $imagePath, $buttonText, $buttonLink, $displayOrder, $isActive, $id]);
            logActivity('update', 'homepage_sliders', $id, $title);
            setFlash('success', 'Slider updated successfully!');
        }
        redirect('/admin/settings/sliders.php');
    } else {
        setFlash('error', implode('<br>', $errors));
    }
}

// Fetch all sliders
$sliders = $pdo->query("SELECT * FROM homepage_sliders ORDER BY display_order, id")->fetchAll();

// Check if editing
$editSlider = null;
if (get('edit')) {
    $stmt = $pdo->prepare("SELECT * FROM homepage_sliders WHERE id = ?");
    $stmt->execute([get('edit')]);
    $editSlider = $stmt->fetch();
}
?>

<style>
/* Sliders Layout */
.sliders-layout {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 24px;
}

@media (max-width: 1024px) {
    .sliders-layout {
        grid-template-columns: 1fr;
    }
}

/* Slider Form Card */
.slider-form-card {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    height: fit-content;
    position: sticky;
    top: 24px;
}

.slider-form-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border-color);
    background: var(--bg-page);
}

.slider-form-header h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
}

.slider-form-body {
    padding: 20px;
}

.slider-form-group {
    margin-bottom: 16px;
}

.slider-form-group:last-child {
    margin-bottom: 0;
}

.slider-form-label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 6px;
}

.slider-form-input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    color: var(--text-primary);
    background: var(--bg-card);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.slider-form-input:focus {
    outline: none;
    border-color: var(--primary-600);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.slider-form-hint {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 4px;
}

.slider-current-image {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 8px;
    border: 1px solid var(--border-color);
}

.slider-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.slider-form-checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    padding-top: 24px;
}

.slider-form-checkbox input {
    width: 18px;
    height: 18px;
    accent-color: var(--primary-600);
}

.slider-form-actions {
    display: flex;
    gap: 8px;
    margin-top: 20px;
}

.slider-form-actions .btn {
    flex: 1;
}

/* Sliders List Card */
.sliders-list-card {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.sliders-list-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border-color);
    background: var(--bg-page);
}

.sliders-list-header h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
}

/* Slider Item */
.slider-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border-color);
    transition: background 0.15s ease;
}

.slider-item:last-child {
    border-bottom: none;
}

.slider-item:hover {
    background: var(--bg-page);
}

.slider-item-image {
    width: 140px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
    background: var(--bg-page);
}

.slider-item-content {
    flex: 1;
    min-width: 0;
}

.slider-item-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.slider-item-subtitle {
    font-size: 13px;
    color: var(--text-secondary);
    margin-bottom: 8px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.slider-item-meta {
    display: flex;
    align-items: center;
    gap: 12px;
}

.slider-item-order {
    font-size: 12px;
    color: var(--text-muted);
}

.slider-item-actions {
    display: flex;
    gap: 8px;
    flex-shrink: 0;
}

.slider-action-btn {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: all 0.15s ease;
}

.slider-action-btn.edit {
    background: var(--info-bg);
    color: var(--info-text);
}

.slider-action-btn.edit:hover {
    background: var(--primary-600);
    color: white;
}

.slider-action-btn.delete {
    background: var(--error-bg);
    color: var(--error-text);
}

.slider-action-btn.delete:hover {
    background: var(--error-border);
    color: white;
}

/* Empty State */
.sliders-empty {
    padding: 48px;
    text-align: center;
    color: var(--text-muted);
}

.sliders-empty i {
    font-size: 48px;
    opacity: 0.5;
    margin-bottom: 16px;
}
</style>

<div class="sliders-layout">
    <!-- Slider Form -->
    <div class="slider-form-card">
        <div class="slider-form-header">
            <h3><?= $editSlider ? 'Edit Slider' : 'Add New Slider' ?></h3>
        </div>
        <form method="POST" enctype="multipart/form-data" class="slider-form-body">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="<?= $editSlider ? 'edit' : 'add' ?>">
            <?php if ($editSlider): ?>
            <input type="hidden" name="id" value="<?= $editSlider['id'] ?>">
            <input type="hidden" name="current_image" value="<?= h($editSlider['image_path']) ?>">
            <?php endif; ?>

            <div class="slider-form-group">
                <label class="slider-form-label">Title</label>
                <input type="text" name="title"
                       value="<?= h($editSlider['title'] ?? '') ?>"
                       class="slider-form-input"
                       placeholder="Slider headline">
            </div>

            <div class="slider-form-group">
                <label class="slider-form-label">Subtitle</label>
                <input type="text" name="subtitle"
                       value="<?= h($editSlider['subtitle'] ?? '') ?>"
                       class="slider-form-input"
                       placeholder="Optional subtitle text">
            </div>

            <div class="slider-form-group">
                <label class="slider-form-label">
                    Image <?= $editSlider ? '' : '<span class="required">*</span>' ?>
                </label>
                <?php if ($editSlider && $editSlider['image_path']): ?>
                <img src="<?= htmlspecialchars($editSlider['image_path'][0] === '/' ? $editSlider['image_path'] : '/' . $editSlider['image_path']) ?>"
                     alt="Current" class="slider-current-image">
                <?php endif; ?>
                <input type="file" name="image" accept="image/*" class="slider-form-input">
                <p class="slider-form-hint">Recommended: 1920&times;1080px (16:9 ratio, JPG/PNG). Keep original aspect ratio &mdash; do not stretch photos.</p>
            </div>

            <div class="slider-form-grid">
                <div class="slider-form-group">
                    <label class="slider-form-label">Button Text</label>
                    <input type="text" name="button_text"
                           value="<?= h($editSlider['button_text'] ?? '') ?>"
                           class="slider-form-input"
                           placeholder="Learn More">
                </div>
                <div class="slider-form-group">
                    <label class="slider-form-label">Button Link</label>
                    <input type="text" name="button_link"
                           value="<?= h($editSlider['button_link'] ?? '') ?>"
                           class="slider-form-input"
                           placeholder="/about.php">
                </div>
            </div>

            <div class="slider-form-grid">
                <div class="slider-form-group">
                    <label class="slider-form-label">Display Order</label>
                    <input type="number" name="display_order"
                           value="<?= h($editSlider['display_order'] ?? 0) ?>"
                           class="slider-form-input">
                </div>
                <div class="slider-form-checkbox">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           <?= ($editSlider['is_active'] ?? 1) ? 'checked' : '' ?>>
                    <label for="is_active" class="slider-form-label" style="margin-bottom: 0;">Active</label>
                </div>
            </div>

            <div class="slider-form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $editSlider ? 'Update' : 'Add Slider' ?>
                </button>
                <?php if ($editSlider): ?>
                <a href="/admin/settings/sliders.php" class="btn btn-secondary">
                    Cancel
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Sliders List -->
    <div class="sliders-list-card">
        <div class="sliders-list-header">
            <h3>Current Sliders (<?= count($sliders) ?>)</h3>
        </div>

        <?php if (empty($sliders)): ?>
        <div class="sliders-empty">
            <i class="fas fa-images"></i>
            <p>No sliders yet. Add your first slider!</p>
        </div>
        <?php else: ?>
        <div>
            <?php foreach ($sliders as $slider): ?>
            <div class="slider-item">
                <img src="<?= htmlspecialchars($slider['image_path'][0] === '/' ? $slider['image_path'] : '/' . $slider['image_path']) ?>"
                     alt="" class="slider-item-image">
                <div class="slider-item-content">
                    <div class="slider-item-title"><?= h($slider['title']) ?></div>
                    <?php if ($slider['subtitle']): ?>
                    <div class="slider-item-subtitle"><?= h($slider['subtitle']) ?></div>
                    <?php endif; ?>
                    <div class="slider-item-meta">
                        <span class="status-badge <?= $slider['is_active'] ? 'active' : 'inactive' ?>">
                            <?= $slider['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                        <span class="slider-item-order">Order: <?= $slider['display_order'] ?></span>
                    </div>
                </div>
                <div class="slider-item-actions">
                    <a href="?edit=<?= $slider['id'] ?>" class="slider-action-btn edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form method="POST" style="display: inline;" onsubmit="return confirmDelete('Delete this slider?')">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $slider['id'] ?>">
                        <button type="submit" class="slider-action-btn delete" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
