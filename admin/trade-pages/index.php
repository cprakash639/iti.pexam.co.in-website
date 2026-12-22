<?php
/**
 * Trade Pages Management - List
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Trade Pages Management';
$breadcrumb = ['Trade Pages' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

$tradePages = $pdo->query("
    SELECT tp.*,
           (SELECT COUNT(*) FROM trade_year_content WHERE trade_page_id = tp.id) as year_sections,
           (SELECT COUNT(*) FROM trade_info_boxes WHERE trade_page_id = tp.id) as info_boxes
    FROM trade_pages tp
    ORDER BY tp.trade_name
")->fetchAll();
?>

<!-- Page Header -->
<div class="page-header">
    <p class="page-header-title">Manage trade intro pages (like ICTSM) with theory, practical links</p>
    <a href="/admin/trade-pages/add.php" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        <span>Add New Trade Page</span>
    </a>
</div>

<?php if (empty($tradePages)): ?>
    <!-- Empty State -->
    <div class="table-container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <p class="empty-state-title">No Trade Pages Found</p>
            <p class="empty-state-text">Create your first trade intro page.</p>
            <a href="/admin/trade-pages/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Trade Page
            </a>
        </div>
    </div>
<?php else: ?>
    <!-- Trade Pages Grid -->
    <div class="grid grid-cols-3">
        <?php foreach ($tradePages as $page): ?>
        <div class="card" style="overflow: hidden;">
            <!-- Card Header with Gradient -->
            <div style="background: linear-gradient(135deg, var(--primary-600), var(--accent-500)); padding: 20px; color: white;">
                <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 4px;"><?= h($page['trade_name']) ?></h3>
                <p style="font-size: 13px; opacity: 0.85; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= h($page['header_title']) ?></p>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <!-- Stats -->
                <div class="flex gap-4 mb-4" style="font-size: 13px; color: var(--text-secondary);">
                    <span>
                        <i class="fas fa-book" style="color: var(--text-muted); margin-right: 4px;"></i>
                        <?= $page['year_sections'] ?> Year Sections
                    </span>
                    <span>
                        <i class="fas fa-info-circle" style="color: var(--text-muted); margin-right: 4px;"></i>
                        <?= $page['info_boxes'] ?> Info Boxes
                    </span>
                </div>

                <!-- Status Badge -->
                <div class="mb-4">
                    <?php if ($page['is_active']): ?>
                        <span class="badge badge-success">Active</span>
                    <?php else: ?>
                        <span class="badge badge-gray">Inactive</span>
                    <?php endif; ?>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2 mb-3">
                    <a href="/admin/trade-pages/edit.php?id=<?= $page['id'] ?>" class="btn btn-sm btn-secondary flex-1" style="justify-content: center;">
                        <i class="fas fa-edit"></i> Edit Page
                    </a>
                    <a href="/admin/trade-pages/content.php?id=<?= $page['id'] ?>" class="btn btn-sm btn-success flex-1" style="justify-content: center;">
                        <i class="fas fa-cog"></i> Manage Content
                    </a>
                </div>

                <!-- View Public Page -->
                <a href="/ictsm/ictsmintro.php?trade=<?= h($page['trade_slug']) ?>" target="_blank" class="btn btn-sm btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-external-link-alt"></i> View Public Page
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
