<?php
/**
 * Gallery Categories Management - List
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Gallery Categories';
$breadcrumb = ['Gallery' => '/admin/gallery/index.php', 'Categories' => null];

require_once __DIR__ . '/../../includes/admin-header.php';
require_once __DIR__ . '/../../../config/database.php';

$pdo = getDBConnection();

// Fetch all categories with image count
$categories = $pdo->query("
    SELECT c.*,
           COUNT(g.id) as image_count
    FROM gallery_categories c
    LEFT JOIN gallery_images g ON c.id = g.category_id
    GROUP BY c.id
    ORDER BY c.display_order, c.name
")->fetchAll();
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Manage gallery categories</p>
    <div class="flex gap-2">
        <a href="/admin/gallery/index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Gallery</span>
        </a>
        <?php if (canEditModule('categories')): ?>
        <a href="/admin/gallery/categories/add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            <span>Add Category</span>
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Categories Table -->
<?php if (empty($categories)): ?>
    <div class="table-container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <p class="empty-state-title">No Categories Found</p>
            <p class="empty-state-text">Start by adding your first gallery category.</p>
            <?php if (canEditModule('categories')): ?>
            <a href="/admin/gallery/categories/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Category
            </a>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Category</th>
                    <th style="width: 150px;">Slug</th>
                    <th style="width: 100px;">Images</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 100px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                <tr>
                    <td>
                        <span class="badge" style="background: #f3e8ff; color: #9333ea; font-weight: 600;">
                            <?= $category['display_order'] ?>
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="thumbnail" style="background: #f3e8ff;">
                                <i class="fas fa-folder" style="color: #9333ea;"></i>
                            </div>
                            <div>
                                <div class="font-medium text-primary"><?= h($category['name']) ?></div>
                                <?php if ($category['description']): ?>
                                    <div class="text-muted truncate" style="font-size: 12px; max-width: 250px;"><?= h($category['description']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <code style="padding: 4px 8px; background: var(--bg-hover); border-radius: 4px; font-size: 12px; color: var(--text-secondary);">
                            <?= h($category['slug']) ?>
                        </code>
                    </td>
                    <td>
                        <span class="badge badge-info">
                            <?= $category['image_count'] ?> image<?= $category['image_count'] != 1 ? 's' : '' ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($category['is_active']): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-gray">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-buttons justify-end">
                            <?php if (canEditModule('categories')): ?>
                            <a href="/admin/gallery/categories/edit.php?id=<?= $category['id'] ?>"
                               class="btn btn-icon btn-sm btn-secondary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (canDeleteModule('categories')): ?>
                            <form action="/admin/gallery/categories/delete.php" method="POST" class="inline"
                                  onsubmit="return confirmDelete('Are you sure? This will also delete all images in this category!')">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= $category['id'] ?>">
                                <button type="submit" class="btn btn-icon btn-sm btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="text-muted mt-4" style="font-size: 13px;">Total: <?= count($categories) ?> categorie(s)</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/admin-footer.php'; ?>
