<?php
/**
 * Gallery Management - List
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Gallery Management';
$breadcrumb = ['Gallery' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

// Get filter parameters
$categoryFilter = get('category', '');

// Fetch categories for filter dropdown
$categories = $pdo->query("SELECT * FROM gallery_categories ORDER BY display_order")->fetchAll();

// Build query with optional filter
$query = "
    SELECT g.*, c.name as category_name
    FROM gallery_images g
    JOIN gallery_categories c ON g.category_id = c.id
";

if ($categoryFilter) {
    $query .= " WHERE g.category_id = :category";
}
$query .= " ORDER BY c.display_order, g.display_order, g.created_at DESC";

$stmt = $pdo->prepare($query);
if ($categoryFilter) {
    $stmt->bindValue(':category', $categoryFilter, PDO::PARAM_INT);
}
$stmt->execute();
$images = $stmt->fetchAll();
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Manage your gallery images and videos</p>
    <div class="flex gap-2">
        <a href="/admin/gallery/categories/index.php" class="btn btn-secondary">
            <i class="fas fa-folder"></i>
            <span>Categories</span>
        </a>
        <?php if (canEditModule('gallery')): ?>
        <a href="/admin/gallery/add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            <span>Add New</span>
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" class="flex items-center gap-4 flex-1">
        <label class="text-secondary" style="font-size: 13px;">Category:</label>
        <select name="category" onchange="this.form.submit()" class="form-select" style="width: 200px; height: 40px;">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $categoryFilter == $cat['id'] ? 'selected' : '' ?>>
                    <?= h($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($categoryFilter): ?>
            <a href="/admin/gallery/index.php" class="btn btn-sm btn-secondary">
                <i class="fas fa-times"></i> Clear
            </a>
        <?php endif; ?>
    </form>
    <span class="text-muted" style="font-size: 13px;">Total: <?= count($images) ?> image(s)</span>
</div>

<!-- Gallery Table -->
<?php if (empty($images)): ?>
    <div class="table-container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-images"></i>
            </div>
            <p class="empty-state-title">No Images Found</p>
            <p class="empty-state-text">Start by adding your first gallery image.</p>
            <a href="/admin/gallery/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Image
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 80px;">Order</th>
                    <th style="width: 100px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($images as $image): ?>
                <tr>
                    <td>
                        <div class="thumbnail">
                            <img src="/<?= h($image['image_path']) ?>"
                                 alt="<?= h($image['alt_text'] ?: $image['title']) ?>"
                                 width="48"
                                 height="48"
                                 loading="lazy">
                        </div>
                    </td>
                    <td>
                        <div class="font-medium text-primary"><?= h($image['title']) ?></div>
                        <?php if ($image['alt_text']): ?>
                            <div class="text-muted" style="font-size: 12px;"><?= h($image['alt_text']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-info"><?= h($image['category_name']) ?></span>
                    </td>
                    <td>
                        <?php if ($image['is_active']): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-gray">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted"><?= $image['display_order'] ?></td>
                    <td>
                        <div class="action-buttons justify-end">
                            <a href="/admin/gallery/edit.php?id=<?= $image['id'] ?>"
                               class="btn btn-icon btn-sm btn-secondary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="/admin/gallery/delete.php" method="POST" class="inline"
                                  onsubmit="return confirmDelete('Are you sure you want to delete this image?')">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= $image['id'] ?>">
                                <button type="submit" class="btn btn-icon btn-sm btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
