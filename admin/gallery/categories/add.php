<?php
/**
 * Add Gallery Category
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Add Category';
$breadcrumb = [
    'Gallery' => '/admin/gallery/index.php',
    'Categories' => '/admin/gallery/categories/index.php',
    'Add' => null
];

require_once __DIR__ . '/../../includes/admin-header.php';
require_once __DIR__ . '/../../../config/database.php';

requireEditPermission('categories');

$pdo = getDBConnection();

// Handle form submission
if (isPost()) {
    validateCSRF();

    $name = trim(post('name'));
    $slug = trim(post('slug'));
    $description = trim(post('description'));
    $displayOrder = (int)post('display_order', 0);
    $isActive = post('is_active') ? 1 : 0;

    $errors = [];

    // Validation
    if (empty($name)) {
        $errors[] = 'Category name is required.';
    }

    if (empty($slug)) {
        // Generate slug from name
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
        $slug = trim($slug, '-');
    }

    // Check for duplicate slug
    $stmt = $pdo->prepare("SELECT id FROM gallery_categories WHERE slug = ?");
    $stmt->execute([$slug]);
    if ($stmt->fetch()) {
        $errors[] = 'A category with this slug already exists.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO gallery_categories (name, slug, description, display_order, is_active)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $slug, $description, $displayOrder, $isActive]);

        $newId = $pdo->lastInsertId();
        logActivity('create', 'gallery_categories', $newId, $name);

        setFlash('success', 'Category added successfully.');
        redirect('/admin/gallery/categories/index.php');
    } else {
        setFlash('error', implode('<br>', $errors));
    }
}

// Get next display order
$stmt = $pdo->query("SELECT MAX(display_order) as max_order FROM gallery_categories");
$nextOrder = ($stmt->fetch()['max_order'] ?? 0) + 1;
?>

<!-- Form Card -->
<div class="form-container">
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <?= csrfField() ?>

                <!-- Name -->
                <div class="form-group">
                    <label for="name" class="form-label">
                        Category Name <span class="required">*</span>
                    </label>
                    <input type="text" id="name" name="name" required
                           value="<?= h(post('name', '')) ?>"
                           class="form-input"
                           placeholder="e.g., Annual Day Celebrations">
                </div>

                <!-- Slug -->
                <div class="form-group">
                    <label for="slug" class="form-label">
                        Slug (URL-friendly name)
                    </label>
                    <input type="text" id="slug" name="slug"
                           value="<?= h(post('slug', '')) ?>"
                           class="form-input"
                           placeholder="auto-generated-from-name"
                           style="background: var(--bg-page);">
                    <p class="form-hint">Leave empty to auto-generate from name</p>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="form-label">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="3"
                              class="form-textarea"
                              placeholder="Brief description of this category"><?= h(post('description', '')) ?></textarea>
                </div>

                <!-- Display Order -->
                <div class="form-group">
                    <label for="display_order" class="form-label">
                        Display Order
                    </label>
                    <input type="number" id="display_order" name="display_order"
                           value="<?= h(post('display_order', $nextOrder)) ?>"
                           class="form-input" style="width: 120px;">
                    <p class="form-hint">Lower numbers appear first</p>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Active (visible on the website)</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Category
                    </button>
                    <a href="/admin/gallery/categories/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Auto-generate slug from name
document.getElementById('name').addEventListener('input', function() {
    const slugField = document.getElementById('slug');
    if (!slugField.value) {
        slugField.placeholder = this.value.toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/admin-footer.php'; ?>
