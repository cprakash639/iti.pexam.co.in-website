<?php
/**
 * Admin Dashboard - Zero CLS + Modern Redesign
 * ITI Nawada Admin Panel
 */

$pageTitle = 'Dashboard';

require_once __DIR__ . '/includes/admin-header.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getDBConnection();

// Get statistics
$stats = [];

// Total gallery images
$stmt = $pdo->query("SELECT COUNT(*) as count FROM gallery_images WHERE is_active = 1");
$stats['gallery_images'] = $stmt->fetch()['count'];

// Total categories
$stmt = $pdo->query("SELECT COUNT(*) as count FROM gallery_categories WHERE is_active = 1");
$stats['categories'] = $stmt->fetch()['count'];

// Total notices
$stmt = $pdo->query("SELECT COUNT(*) as count FROM notices WHERE is_active = 1");
$stats['notices'] = $stmt->fetch()['count'];

// New notices (with is_new flag)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM notices WHERE is_active = 1 AND is_new = 1");
$stats['new_notices'] = $stmt->fetch()['count'];

// Recent notices
$stmt = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC LIMIT 5");
$recentNotices = $stmt->fetchAll();

// Recent gallery uploads
$stmt = $pdo->query("
    SELECT g.*, c.name as category_name
    FROM gallery_images g
    JOIN gallery_categories c ON g.category_id = c.id
    ORDER BY g.created_at DESC
    LIMIT 6
");
$recentImages = $stmt->fetchAll();
?>

<!-- Stats Cards - Fixed Height -->
<div class="grid grid-cols-4 mb-6">
    <!-- Gallery Images -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <p class="stat-card-label">Gallery Images</p>
                <p class="stat-card-value"><?= $stats['gallery_images'] ?></p>
            </div>
            <div class="stat-card-icon" style="background: var(--primary-100); color: var(--primary-600);">
                <i class="fas fa-images"></i>
            </div>
        </div>
        <a href="/admin/gallery/index.php" class="stat-card-link">
            Manage Gallery <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <!-- Categories -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <p class="stat-card-label">Categories</p>
                <p class="stat-card-value"><?= $stats['categories'] ?></p>
            </div>
            <div class="stat-card-icon" style="background: #f3e8ff; color: #9333ea;">
                <i class="fas fa-folder"></i>
            </div>
        </div>
        <a href="/admin/gallery/categories/index.php" class="stat-card-link">
            Manage Categories <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <!-- Total Notices -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <p class="stat-card-label">Total Notices</p>
                <p class="stat-card-value"><?= $stats['notices'] ?></p>
            </div>
            <div class="stat-card-icon" style="background: var(--success-bg); color: var(--success-border);">
                <i class="fas fa-bullhorn"></i>
            </div>
        </div>
        <a href="/admin/notices/index.php" class="stat-card-link">
            Manage Notices <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <!-- New Notices -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <p class="stat-card-label">New Notices</p>
                <p class="stat-card-value"><?= $stats['new_notices'] ?></p>
            </div>
            <div class="stat-card-icon" style="background: var(--error-bg); color: var(--error-border);">
                <i class="fas fa-bell"></i>
            </div>
        </div>
        <span class="text-muted" style="font-size: 13px;">With NEW badge</span>
    </div>
</div>

<!-- Quick Actions -->
<div class="card mb-6">
    <div class="card-header">
        <h3 class="card-title">Quick Actions</h3>
    </div>
    <div class="card-body">
        <div class="flex gap-3" style="flex-wrap: wrap;">
            <a href="/admin/gallery/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                <span>Add Gallery Image</span>
            </a>
            <a href="/admin/notices/add.php" class="btn btn-success">
                <i class="fas fa-plus"></i>
                <span>Add Notice</span>
            </a>
            <a href="/admin/trades/add.php" class="btn btn-secondary">
                <i class="fas fa-plus"></i>
                <span>Add Trade</span>
            </a>
            <a href="/" target="_blank" class="btn btn-secondary">
                <i class="fas fa-external-link-alt"></i>
                <span>View Website</span>
            </a>
        </div>
    </div>
</div>

<!-- Recent Content Grid -->
<div class="grid grid-cols-2">
    <!-- Recent Notices -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Notices</h3>
            <a href="/admin/notices/index.php" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <?php if (empty($recentNotices)): ?>
            <div class="empty-state" style="min-height: 200px;">
                <div class="empty-state-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <p class="empty-state-title">No Notices Yet</p>
                <p class="empty-state-text">Add your first notice to get started.</p>
                <a href="/admin/notices/add.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add Notice
                </a>
            </div>
        <?php else: ?>
            <div style="max-height: 360px; overflow-y: auto;">
                <table class="data-table">
                    <tbody>
                        <?php foreach ($recentNotices as $notice): ?>
                        <tr>
                            <td style="width: 48px;">
                                <div class="thumbnail" style="width: 40px; height: 40px; min-width: 40px; background: <?= $notice['is_new'] ? 'var(--error-bg)' : 'var(--bg-hover)' ?>;">
                                    <i class="fas fa-<?= $notice['attachment_type'] === 'pdf' ? 'file-pdf' : ($notice['attachment_type'] === 'image' ? 'image' : 'bullhorn') ?>" style="color: <?= $notice['is_new'] ? 'var(--error-border)' : 'var(--text-muted)' ?>;"></i>
                                </div>
                            </td>
                            <td>
                                <div class="font-medium text-primary truncate" style="max-width: 250px;">
                                    <?= h($notice['title']) ?>
                                </div>
                                <div class="text-muted" style="font-size: 12px;"><?= formatDate($notice['publish_date']) ?></div>
                            </td>
                            <td style="width: 80px; text-align: right;">
                                <?php if ($notice['is_new']): ?>
                                    <span class="badge badge-error">NEW</span>
                                <?php else: ?>
                                    <span class="badge badge-gray">Normal</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Gallery Uploads -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Gallery Uploads</h3>
            <a href="/admin/gallery/index.php" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <?php if (empty($recentImages)): ?>
            <div class="empty-state" style="min-height: 200px;">
                <div class="empty-state-icon">
                    <i class="fas fa-images"></i>
                </div>
                <p class="empty-state-title">No Images Yet</p>
                <p class="empty-state-text">Upload your first image to get started.</p>
                <a href="/admin/gallery/add.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add Image
                </a>
            </div>
        <?php else: ?>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                    <?php foreach ($recentImages as $image): ?>
                    <div style="position: relative; aspect-ratio: 1; border-radius: var(--radius-md); overflow: hidden; background: var(--bg-hover);">
                        <img src="/<?= h($image['image_path']) ?>"
                             alt="<?= h($image['alt_text'] ?: $image['title']) ?>"
                             width="120"
                             height="120"
                             loading="lazy"
                             style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%); opacity: 0; transition: opacity 0.2s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0">
                            <div style="position: absolute; bottom: 8px; left: 8px; right: 8px;">
                                <p style="color: white; font-size: 11px; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= h($image['title']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
