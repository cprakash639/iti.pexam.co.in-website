<?php
/**
 * Edit Trade
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$pdo = getDBConnection();
$id = (int)get('id');

if (!$id) {
    setFlash('error', 'Invalid trade ID.');
    redirect('/admin/trades/index.php');
}

// Fetch existing trade
$stmt = $pdo->prepare("SELECT * FROM trades WHERE id = ?");
$stmt->execute([$id]);
$trade = $stmt->fetch();

if (!$trade) {
    setFlash('error', 'Trade not found.');
    redirect('/admin/trades/index.php');
}

$pageTitle = 'Edit Trade';
$breadcrumb = ['Homepage Trades' => '/admin/trades/index.php', 'Edit' => null];

require_once __DIR__ . '/../includes/admin-header.php';

if (isPost()) {
    validateCSRF();

    $name = trim(post('name'));
    $short_name = trim(post('short_name'));
    $description = trim(post('description'));
    $duration = post('duration');
    $intake = (int)post('intake');
    $icon = post('icon') ?: 'fa-cogs';
    $category = post('category');
    $pdf_link = post('pdf_link');
    $notes_link = post('notes_link');
    $page_link = post('page_link');
    $display_order = (int)post('display_order');
    $is_active = post('is_active') ? 1 : 0;

    // Handle Icon Image Upload with auto-compression
    $icon_image_path = $trade['icon_image'];
    if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'svg', 'webp'];
        $filename = $_FILES['icon_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $uploadDir = __DIR__ . '/../../uploads/icons/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFilename = 'trade_' . uniqid() . '.' . $ext;
            $destPath = $uploadDir . $newFilename;
            $uploaded = false;

            // Compress if image is over 200KB (skip SVG)
            if ($ext !== 'svg' && $_FILES['icon_image']['size'] > 204800) {
                $uploaded = compressImage($_FILES['icon_image']['tmp_name'], $destPath, 204800);
            } else {
                $uploaded = move_uploaded_file($_FILES['icon_image']['tmp_name'], $destPath);
            }

            if ($uploaded) {
                if ($trade['icon_image'] && file_exists(__DIR__ . '/../../' . $trade['icon_image'])) {
                    @unlink(__DIR__ . '/../../' . $trade['icon_image']);
                }
                $icon_image_path = 'uploads/icons/' . $newFilename;
            }
        } else {
            setFlash('error', 'Invalid file type. Only JPG, PNG, SVG, WEBP allowed.');
            $error = true;
        }
    }

    if (empty($name)) {
        setFlash('error', 'Trade name is required.');
    } elseif (isset($error)) {
        // already set flash
    } else {
        try {
            $sql = "UPDATE trades SET
                    name = ?, short_name = ?, description = ?, duration = ?, intake = ?,
                    icon = ?, icon_image = ?, category = ?, pdf_link = ?, notes_link = ?, page_link = ?,
                    display_order = ?, is_active = ?, updated_at = NOW()
                    WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $short_name, $description, $duration, $intake,
                $icon, $icon_image_path, $category, $pdf_link, $notes_link, $page_link,
                $display_order, $is_active, $id
            ]);

            setFlash('success', 'Trade updated successfully!');
            redirect('/admin/trades/index.php');
        } catch (Exception $e) {
            setFlash('error', 'Database Error: ' . $e->getMessage());
        }
    }
}
?>

<!-- Form Card -->
<div class="form-container" style="max-width: 900px;">
    <div class="card">
        <div class="card-header">
            <h3>Edit Trade: <?= h($trade['name']) ?></h3>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>

                <div class="form-grid">
                    <!-- Trade Name -->
                    <div class="form-group full-width">
                        <label class="form-label">Trade Name <span class="required">*</span></label>
                        <input type="text" name="name" required value="<?= h($trade['name']) ?>" class="form-input">
                    </div>

                    <!-- Short Name -->
                    <div class="form-group">
                        <label class="form-label">Short Name (Code)</label>
                        <input type="text" name="short_name" value="<?= h($trade['short_name']) ?>" class="form-input">
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="engineering" <?= $trade['category'] === 'engineering' ? 'selected' : '' ?>>Engineering</option>
                            <option value="non-engineering" <?= $trade['category'] === 'non-engineering' ? 'selected' : '' ?>>Non-Engineering</option>
                        </select>
                    </div>

                    <!-- Duration -->
                    <div class="form-group">
                        <label class="form-label">Duration</label>
                        <select name="duration" class="form-select">
                            <option value="2 Years" <?= $trade['duration'] === '2 Years' ? 'selected' : '' ?>>2 Years</option>
                            <option value="1 Year" <?= $trade['duration'] === '1 Year' ? 'selected' : '' ?>>1 Year</option>
                            <option value="6 Months" <?= $trade['duration'] === '6 Months' ? 'selected' : '' ?>>6 Months</option>
                        </select>
                    </div>

                    <!-- Intake -->
                    <div class="form-group">
                        <label class="form-label">Intake Capacity</label>
                        <input type="number" name="intake" value="<?= h($trade['intake']) ?>" min="0" class="form-input">
                    </div>

                    <!-- Description -->
                    <div class="form-group full-width">
                        <label class="form-label">Short Description</label>
                        <textarea name="description" rows="3" class="form-textarea"><?= h($trade['description']) ?></textarea>
                    </div>

                    <!-- Icon Image -->
                    <div class="form-group">
                        <label class="form-label">Upload Custom Icon (Image)</label>
                        <?php if (!empty($trade['icon_image'])): ?>
                            <div class="current-icon-preview">
                                <img src="/<?= h($trade['icon_image']) ?>" alt="Current Icon">
                                <span class="badge badge-success">Current Image</span>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="icon_image" accept="image/*" class="form-input">
                        <p class="form-hint">Upload new to replace. Prefer transparent PNG.</p>
                    </div>

                    <!-- Icon (Font) -->
                    <div class="form-group">
                        <label class="form-label">Or FontAwesome Icon</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">fa-</span>
                            <input type="text" name="icon" value="<?= h(str_replace('fa-', '', $trade['icon'])) ?>" class="form-input with-prefix">
                        </div>
                    </div>

                    <!-- Page Link -->
                    <div class="form-group">
                        <label class="form-label">Detail Page Link</label>
                        <input type="text" name="page_link" value="<?= h($trade['page_link']) ?>" class="form-input">
                    </div>

                    <!-- Syllabus Link -->
                    <div class="form-group">
                        <label class="form-label">Syllabus Link (PDF/URL)</label>
                        <input type="text" name="pdf_link" value="<?= h($trade['pdf_link']) ?>" class="form-input">
                    </div>

                    <!-- Notes Link -->
                    <div class="form-group">
                        <label class="form-label">Notes Link (PDF/URL)</label>
                        <input type="text" name="notes_link" value="<?= h($trade['notes_link'] ?? '') ?>" class="form-input">
                    </div>

                    <!-- Display Order -->
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" value="<?= h($trade['display_order']) ?>" class="form-input">
                    </div>

                    <!-- Status -->
                    <div class="form-group full-width">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_active" id="is_active" value="1" <?= $trade['is_active'] ? 'checked' : '' ?>>
                            <span>Active (Show on Homepage)</span>
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Trade
                    </button>
                    <a href="/admin/trades/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
