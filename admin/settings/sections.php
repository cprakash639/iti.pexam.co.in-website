<?php
/**
 * Homepage Sections Management
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Homepage Sections';
$breadcrumb = ['Settings' => '/admin/settings/index.php', 'Sections' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

requireEditPermission('settings');

$pdo = getDBConnection();

// Handle form submission
if (isPost()) {
    validateCSRF();

    $id = post('id');
    $title = trim(post('title'));
    $content = trim(post('content'));
    $fullContent = trim(post('full_content'));
    $isActive = post('is_active') ? 1 : 0;

    $stmt = $pdo->prepare("UPDATE homepage_sections SET title = ?, content = ?, full_content = ?, is_active = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$title, $content, $fullContent, $isActive, $id]);

    logActivity('update', 'homepage_sections', $id, $title);
    setFlash('success', 'Section updated successfully!');
    redirect('/admin/settings/sections.php');
}

// Fetch all sections
$sections = $pdo->query("SELECT * FROM homepage_sections ORDER BY display_order")->fetchAll();

// Get section being edited
$editSection = null;
if (get('edit')) {
    $stmt = $pdo->prepare("SELECT * FROM homepage_sections WHERE id = ?");
    $stmt->execute([get('edit')]);
    $editSection = $stmt->fetch();
}

$sectionIcons = [
    'about' => 'fa-info-circle',
    'principal_message' => 'fa-user-tie',
    'vision' => 'fa-eye',
    'mission' => 'fa-bullseye'
];
?>

<style>
/* Sections Layout */
.sections-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 24px;
}

@media (max-width: 1024px) {
    .sections-layout {
        grid-template-columns: 1fr;
    }
}

/* Sections List Card */
.sections-list-card {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    height: fit-content;
    position: sticky;
    top: 24px;
}

.sections-list-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border-color);
    background: var(--bg-page);
}

.sections-list-header h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
}

/* Section Item */
.section-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    border-bottom: 1px solid var(--border-color);
    text-decoration: none;
    transition: all 0.15s ease;
    cursor: pointer;
}

.section-item:last-child {
    border-bottom: none;
}

.section-item:hover {
    background: var(--bg-page);
}

.section-item.active {
    background: var(--primary-600);
    border-left: 4px solid var(--accent-500);
}

.section-item.active .section-item-icon {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.section-item.active .section-item-title {
    color: white;
}

.section-item.active .section-item-key {
    color: rgba(255, 255, 255, 0.7);
}

.section-item.active .section-item-status {
    background: rgba(255, 255, 255, 0.3);
}

.section-item.active .section-item-status.active-status {
    background: var(--success-bg);
}

.section-item-icon {
    width: 40px;
    height: 40px;
    background: var(--primary-600);
    background: rgba(37, 99, 235, 0.1);
    color: var(--primary-600);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.section-item-content {
    flex: 1;
    min-width: 0;
}

.section-item-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.section-item-key {
    font-size: 12px;
    color: var(--text-muted);
}

.section-item-status {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
    background: var(--text-muted);
}

.section-item-status.active-status {
    background: var(--success-border);
}

/* Edit Form Card */
.section-edit-card {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.section-edit-header {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border-color);
    background: var(--bg-page);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.section-edit-header h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
}

.section-edit-key {
    font-size: 13px;
    color: var(--text-muted);
}

.section-edit-key code {
    background: var(--bg-card);
    padding: 4px 10px;
    border-radius: 6px;
    border: 1px solid var(--border-color);
    font-family: monospace;
    font-size: 12px;
}

.section-edit-body {
    padding: 24px;
}

.section-form-group {
    margin-bottom: 20px;
}

.section-form-group:last-child {
    margin-bottom: 0;
}

.section-form-label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.section-form-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    color: var(--text-primary);
    background: var(--bg-card);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.section-form-input:focus {
    outline: none;
    border-color: var(--primary-600);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.section-form-textarea {
    min-height: 180px;
    resize: vertical;
    font-family: inherit;
    line-height: 1.6;
}

.section-form-textarea.tall {
    min-height: 280px;
}

.section-form-hint {
    font-size: 13px;
    color: var(--text-muted);
    margin-top: 6px;
}

.section-form-checkbox {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 0;
}

.section-form-checkbox input {
    width: 20px;
    height: 20px;
    accent-color: var(--primary-600);
}

.section-form-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid var(--border-color);
}

/* Empty State */
.section-empty {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    padding: 64px;
    text-align: center;
    color: var(--text-muted);
}

.section-empty i {
    font-size: 48px;
    opacity: 0.5;
    margin-bottom: 16px;
}
</style>

<div class="sections-layout">
    <!-- Sections List -->
    <div class="sections-list-card">
        <div class="sections-list-header">
            <h3>Homepage Sections</h3>
        </div>
        <div>
            <?php foreach ($sections as $section): ?>
            <a href="?edit=<?= $section['id'] ?>"
               class="section-item <?= ($editSection && $editSection['id'] == $section['id']) ? 'active' : '' ?>">
                <div class="section-item-icon">
                    <i class="fas <?= $sectionIcons[$section['section_key']] ?? 'fa-file-alt' ?>"></i>
                </div>
                <div class="section-item-content">
                    <div class="section-item-title"><?= h($section['title']) ?></div>
                    <div class="section-item-key"><?= $section['section_key'] ?></div>
                </div>
                <span class="section-item-status <?= $section['is_active'] ? 'active-status' : '' ?>"></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Edit Form -->
    <?php if ($editSection): ?>
    <div class="section-edit-card">
        <div class="section-edit-header">
            <h3>Edit: <?= h($editSection['title']) ?></h3>
            <span class="section-edit-key">
                Key: <code><?= h($editSection['section_key']) ?></code>
            </span>
        </div>
        <form method="POST" class="section-edit-body">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= $editSection['id'] ?>">

            <div class="section-form-group">
                <label class="section-form-label">Section Title</label>
                <input type="text" name="title" required
                       value="<?= h($editSection['title']) ?>"
                       class="section-form-input">
            </div>

            <div class="section-form-group">
                <label class="section-form-label">Content (Homepage Preview)</label>
                <textarea name="content" rows="8"
                          class="section-form-input section-form-textarea"><?= h($editSection['content']) ?></textarea>
                <p class="section-form-hint">Shown on the homepage. You can use basic HTML for formatting.</p>
            </div>

            <div class="section-form-group">
                <label class="section-form-label">Full Content (View More Page)</label>
                <textarea name="full_content" rows="12"
                          class="section-form-input section-form-textarea tall"><?= h($editSection['full_content'] ?? '') ?></textarea>
                <p class="section-form-hint">Detailed content shown when visitors click "View More".</p>
            </div>

            <div class="section-form-checkbox">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       <?= $editSection['is_active'] ? 'checked' : '' ?>>
                <label for="is_active">Show on homepage</label>
            </div>

            <div class="section-form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="/admin/settings/sections.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
    <?php else: ?>
    <div class="section-empty">
        <i class="fas fa-edit"></i>
        <p>Select a section from the left to edit its content</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
