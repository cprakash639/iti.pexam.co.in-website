<?php
/**
 * Edit Gallery Category
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../../config/database.php';

requireEditPermission('categories');

$pdo = getDBConnection();

// Get category ID
$id = get('id');
if (!$id) {
    setFlash('error', 'Category ID is required.');
    redirect('/admin/gallery/categories/index.php');
}

// Fetch category
$stmt = $pdo->prepare("SELECT * FROM gallery_categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    setFlash('error', 'Category not found.');
    redirect('/admin/gallery/categories/index.php');
}

$pageTitle = 'Edit Category';
$breadcrumb = [
    'Gallery' => '/admin/gallery/index.php',
    'Categories' => '/admin/gallery/categories/index.php',
    'Edit' => null
];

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
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
        $slug = trim($slug, '-');
    }

    // Check for duplicate slug (excluding current)
    $stmt = $pdo->prepare("SELECT id FROM gallery_categories WHERE slug = ? AND id != ?");
    $stmt->execute([$slug, $id]);
    if ($stmt->fetch()) {
        $errors[] = 'A category with this slug already exists.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE gallery_categories
            SET name = ?, slug = ?, description = ?, display_order = ?, is_active = ?
            WHERE id = ?
        ");
        $stmt->execute([$name, $slug, $description, $displayOrder, $isActive, $id]);

        logActivity('update', 'gallery_categories', $id, $name);

        setFlash('success', 'Category updated successfully.');
        redirect('/admin/gallery/categories/index.php');
    } else {
        setFlash('error', implode('<br>', $errors));
    }
}

require_once __DIR__ . '/../../includes/admin-header.php';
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
                           value="<?= h(post('name', $category['name'])) ?>"
                           class="form-input">
                </div>

                <!-- Slug -->
                <div class="form-group">
                    <label for="slug" class="form-label">
                        Slug (URL-friendly name)
                    </label>
                    <input type="text" id="slug" name="slug"
                           value="<?= h(post('slug', $category['slug'])) ?>"
                           class="form-input">
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="form-label">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="3"
                              class="form-textarea"><?= h(post('description', $category['description'])) ?></textarea>
                </div>

                <!-- Display Order -->
                <div class="form-group">
                    <label for="display_order" class="form-label">
                        Display Order
                    </label>
                    <input type="number" id="display_order" name="display_order"
                           value="<?= h(post('display_order', $category['display_order'])) ?>"
                           class="form-input" style="width: 120px;">
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1"
                               <?= post('is_active', $category['is_active']) ? 'checked' : '' ?>>
                        <span>Active (visible on the website)</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="/admin/gallery/categories/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/admin-footer.php'; ?>
