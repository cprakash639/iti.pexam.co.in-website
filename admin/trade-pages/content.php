<?php
/**
 * Trade Pages - Content Management
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

$id = get('id');
if (!$id) {
    setFlash('error', 'Invalid page ID');
    redirect('/admin/trade-pages/index.php');
}

$stmt = $pdo->prepare("SELECT * FROM trade_pages WHERE id = ?");
$stmt->execute([$id]);
$tradePage = $stmt->fetch();

if (!$tradePage) {
    setFlash('error', 'Trade page not found');
    redirect('/admin/trade-pages/index.php');
}

$pageTitle = 'Manage: ' . $tradePage['trade_name'];
$breadcrumb = ['Trade Pages' => '/admin/trade-pages/index.php', $tradePage['trade_name'] => null];

// Fetch year content
$yearContent = $pdo->prepare("SELECT * FROM trade_year_content WHERE trade_page_id = ? ORDER BY year");
$yearContent->execute([$id]);
$yearSections = $yearContent->fetchAll();

// Fetch info boxes
$infoBoxes = $pdo->prepare("SELECT * FROM trade_info_boxes WHERE trade_page_id = ? ORDER BY display_order");
$infoBoxes->execute([$id]);
$boxes = $infoBoxes->fetchAll();

// Handle form submissions
if (isPost()) {
    if (!verifyCSRFToken(post('csrf_token'))) {
        setFlash('error', 'Invalid request');
        redirect('/admin/trade-pages/content.php?id=' . $id);
    }

    $action = post('action');

    if ($action === 'save_year') {
        $year = post('year');
        $data = [
            'section_title' => trim(post('section_title')),
            'description' => trim(post('description')),
            'key_topics' => trim(post('key_topics')),
            'theory_link' => trim(post('theory_link')),
            'practical_link' => trim(post('practical_link')),
            'video_link' => trim(post('video_link'))
        ];

        // Check if exists
        $stmt = $pdo->prepare("SELECT id FROM trade_year_content WHERE trade_page_id = ? AND year = ?");
        $stmt->execute([$id, $year]);
        $existing = $stmt->fetch();

        if ($existing) {
            $stmt = $pdo->prepare("UPDATE trade_year_content SET section_title=?, description=?, key_topics=?, theory_link=?, practical_link=?, video_link=? WHERE id=?");
            $stmt->execute([$data['section_title'], $data['description'], $data['key_topics'], $data['theory_link'], $data['practical_link'], $data['video_link'], $existing['id']]);
            logActivity('update', 'trade_year_content', $existing['id'], $tradePage['trade_name'] . ' - ' . $year . ' Year');
        } else {
            $stmt = $pdo->prepare("INSERT INTO trade_year_content (trade_page_id, year, section_title, description, key_topics, theory_link, practical_link, video_link) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([$id, $year, $data['section_title'], $data['description'], $data['key_topics'], $data['theory_link'], $data['practical_link'], $data['video_link']]);
            logActivity('create', 'trade_year_content', $pdo->lastInsertId(), $tradePage['trade_name'] . ' - ' . $year . ' Year');
        }
        setFlash('success', $year . ' Year content saved!');
    }

    if ($action === 'save_box') {
        $boxId = post('box_id');
        $data = [
            'box_title' => trim(post('box_title')),
            'box_content' => trim(post('box_content')),
            'display_order' => (int)post('display_order')
        ];

        if ($boxId) {
            $stmt = $pdo->prepare("UPDATE trade_info_boxes SET box_title=?, box_content=?, display_order=? WHERE id=?");
            $stmt->execute([$data['box_title'], $data['box_content'], $data['display_order'], $boxId]);
            logActivity('update', 'trade_info_boxes', $boxId, $data['box_title']);
        } else {
            $stmt = $pdo->prepare("INSERT INTO trade_info_boxes (trade_page_id, box_title, box_content, display_order) VALUES (?,?,?,?)");
            $stmt->execute([$id, $data['box_title'], $data['box_content'], $data['display_order']]);
            logActivity('create', 'trade_info_boxes', $pdo->lastInsertId(), $data['box_title']);
        }
        setFlash('success', 'Info box saved!');
    }

    if ($action === 'delete_box') {
        $boxId = post('box_id');
        $stmt = $pdo->prepare("DELETE FROM trade_info_boxes WHERE id = ?");
        $stmt->execute([$boxId]);
        logActivity('delete', 'trade_info_boxes', $boxId);
        setFlash('success', 'Info box deleted!');
    }

    redirect('/admin/trade-pages/content.php?id=' . $id);
}

// Index year sections by year
$yearData = ['1st' => null, '2nd' => null];
foreach ($yearSections as $section) {
    $yearData[$section['year']] = $section;
}

require_once __DIR__ . '/../includes/admin-header.php';
?>

<style>
/* Content Page Styles */
.content-header-banner {
    background: linear-gradient(135deg, var(--sidebar-bg) 0%, var(--accent-600) 100%);
    border-radius: 12px;
    padding: 24px;
    color: white;
    margin-bottom: 24px;
}

.content-header-title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 6px;
}

.content-header-subtitle {
    opacity: 0.8;
    font-size: 14px;
}

.content-header-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 16px;
    padding: 8px 16px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 8px;
    color: white;
    text-decoration: none;
    font-size: 13px;
    transition: background 0.15s ease;
}

.content-header-link:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Year Sections Grid */
.year-sections-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    margin-bottom: 24px;
}

@media (max-width: 1024px) {
    .year-sections-grid {
        grid-template-columns: 1fr;
    }
}

/* Year Card */
.year-card {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.year-card-header {
    padding: 16px 20px;
    color: white;
    display: flex;
    align-items: center;
    gap: 10px;
}

.year-card-header.first-year {
    background: var(--primary-600);
}

.year-card-header.second-year {
    background: var(--success-border);
}

.year-card-header h3 {
    font-size: 16px;
    font-weight: 600;
}

.year-card-body {
    padding: 20px;
}

.year-form-group {
    margin-bottom: 16px;
}

.year-form-group:last-child {
    margin-bottom: 0;
}

.year-form-label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 6px;
}

.year-form-label span {
    font-weight: 400;
    color: var(--text-muted);
}

.year-form-input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    color: var(--text-primary);
    background: var(--bg-card);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.year-form-input:focus {
    outline: none;
    border-color: var(--primary-600);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.year-form-textarea {
    min-height: 80px;
    resize: vertical;
    font-family: inherit;
}

.year-form-textarea.mono {
    font-family: monospace;
    font-size: 13px;
}

.year-links-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

@media (max-width: 768px) {
    .year-links-grid {
        grid-template-columns: 1fr;
    }
}

.year-save-btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 16px;
    transition: opacity 0.15s ease;
}

.year-save-btn:hover {
    opacity: 0.9;
}

.year-save-btn.first-year {
    background: var(--primary-600);
}

.year-save-btn.second-year {
    background: var(--success-border);
}

/* Info Boxes Section */
.info-boxes-card {
    background: var(--bg-card);
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.info-boxes-header {
    padding: 16px 20px;
    background: var(--sidebar-bg);
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.info-boxes-header h3 {
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-boxes-body {
    padding: 20px;
}

/* Info Box Item */
.info-box-item {
    background: var(--bg-page);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 16px;
    margin-bottom: 16px;
}

.info-box-row {
    display: flex;
    gap: 12px;
    margin-bottom: 12px;
}

.info-box-title-input {
    flex: 1;
}

.info-box-order-input {
    width: 100px;
}

.info-box-content {
    margin-bottom: 12px;
}

.info-box-actions {
    display: flex;
    gap: 8px;
}

/* Add New Box */
.add-box-card {
    border: 2px dashed var(--border-color);
    border-radius: 10px;
    padding: 20px;
    background: var(--bg-page);
}

.add-box-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.add-box-title i {
    color: var(--success-border);
}
</style>

<div>
    <!-- Page Header Banner -->
    <div class="content-header-banner">
        <h2 class="content-header-title"><?= h($tradePage['header_title']) ?></h2>
        <p class="content-header-subtitle"><?= h($tradePage['header_subtitle']) ?></p>
        <a href="/admin/trade-pages/edit.php?id=<?= $id ?>" class="content-header-link">
            <i class="fas fa-edit"></i> Edit Page Settings
        </a>
    </div>

    <!-- Year Sections -->
    <div class="year-sections-grid">
        <?php foreach (['1st', '2nd'] as $year): ?>
        <?php $data = $yearData[$year]; ?>
        <div class="year-card">
            <div class="year-card-header <?= $year === '1st' ? 'first-year' : 'second-year' ?>">
                <i class="fas fa-<?= $year === '1st' ? 'book-open' : 'graduation-cap' ?>"></i>
                <h3><?= $year ?> Year Content</h3>
            </div>
            <form method="POST" class="year-card-body">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="save_year">
                <input type="hidden" name="year" value="<?= $year ?>">

                <div class="year-form-group">
                    <label class="year-form-label">Section Title</label>
                    <input type="text" name="section_title" value="<?= h($data['section_title'] ?? '') ?>"
                           class="year-form-input" placeholder="e.g., ICTSM – <?= $year ?> Year Theory">
                </div>

                <div class="year-form-group">
                    <label class="year-form-label">Description</label>
                    <textarea name="description" rows="3" class="year-form-input year-form-textarea"><?= h($data['description'] ?? '') ?></textarea>
                </div>

                <div class="year-form-group">
                    <label class="year-form-label">Key Topics <span>(one per line)</span></label>
                    <textarea name="key_topics" rows="5" class="year-form-input year-form-textarea mono"><?= h($data['key_topics'] ?? '') ?></textarea>
                </div>

                <div class="year-links-grid">
                    <div class="year-form-group">
                        <label class="year-form-label">Theory Link</label>
                        <input type="url" name="theory_link" value="<?= h($data['theory_link'] ?? '') ?>" class="year-form-input">
                    </div>
                    <div class="year-form-group">
                        <label class="year-form-label">Practical Link</label>
                        <input type="url" name="practical_link" value="<?= h($data['practical_link'] ?? '') ?>" class="year-form-input">
                    </div>
                    <div class="year-form-group">
                        <label class="year-form-label">Video Link</label>
                        <input type="url" name="video_link" value="<?= h($data['video_link'] ?? '') ?>" class="year-form-input">
                    </div>
                </div>

                <button type="submit" class="year-save-btn <?= $year === '1st' ? 'first-year' : 'second-year' ?>">
                    <i class="fas fa-save"></i> Save <?= $year ?> Year
                </button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Info Boxes -->
    <div class="info-boxes-card">
        <div class="info-boxes-header">
            <h3><i class="fas fa-info-circle"></i> Info Boxes (Job Roles, Higher Studies, etc.)</h3>
        </div>
        <div class="info-boxes-body">
            <!-- Existing boxes -->
            <?php foreach ($boxes as $box): ?>
            <div class="info-box-item">
                <form method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="save_box">
                    <input type="hidden" name="box_id" value="<?= $box['id'] ?>">

                    <div class="info-box-row">
                        <div class="info-box-title-input">
                            <input type="text" name="box_title" value="<?= h($box['box_title']) ?>" class="year-form-input" placeholder="Box Title">
                        </div>
                        <div class="info-box-order-input">
                            <input type="number" name="display_order" value="<?= $box['display_order'] ?>" class="year-form-input" placeholder="Order">
                        </div>
                    </div>
                    <div class="info-box-content">
                        <textarea name="box_content" rows="4" class="year-form-input year-form-textarea"><?= h($box['box_content']) ?></textarea>
                    </div>
                    <div class="info-box-actions">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-save"></i> Save
                        </button>
                        <button type="submit" name="action" value="delete_box" onclick="return confirm('Delete this box?')" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </form>
            </div>
            <?php endforeach; ?>

            <!-- Add new box -->
            <div class="add-box-card">
                <form method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="save_box">
                    <input type="hidden" name="box_id" value="">

                    <div class="add-box-title">
                        <i class="fas fa-plus"></i> Add New Info Box
                    </div>
                    <div class="info-box-row">
                        <div class="info-box-title-input">
                            <input type="text" name="box_title" class="year-form-input" placeholder="Box Title (e.g., Job Roles)">
                        </div>
                        <div class="info-box-order-input">
                            <input type="number" name="display_order" value="0" class="year-form-input" placeholder="Order">
                        </div>
                    </div>
                    <div class="info-box-content">
                        <textarea name="box_content" rows="4" class="year-form-input year-form-textarea" placeholder="Content (one item per line)"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-plus"></i> Add Box
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
