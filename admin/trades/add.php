<?php
/**
 * Add Trade
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Add Trade';
$breadcrumb = ['Homepage Trades' => '/admin/trades/index.php', 'Add' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$pdo = getDBConnection();

if (isPost()) {
    validateCSRF();

    $name = trim(post('name'));
    $slug = slugify($name);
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
    $icon_image_path = null;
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

            // Compress if image is over 200KB (skip SVG)
            if ($ext !== 'svg' && $_FILES['icon_image']['size'] > 204800) {
                if (compressImage($_FILES['icon_image']['tmp_name'], $destPath, 204800)) {
                    $icon_image_path = 'uploads/icons/' . $newFilename;
                }
            } else {
                if (move_uploaded_file($_FILES['icon_image']['tmp_name'], $destPath)) {
                    $icon_image_path = 'uploads/icons/' . $newFilename;
                }
            }
        } else {
            setFlash('error', 'Invalid file type. Only JPG, PNG, SVG, WEBP allowed.');
            $error = true;
        }
    }

    // Basic Validation
    if (empty($name)) {
        setFlash('error', 'Trade name is required.');
    } elseif (isset($error)) {
        // already set flash
    } else {
        // Check for duplicate slug
        $stmt = $pdo->prepare("SELECT id FROM trades WHERE slug = ?");
        $stmt->execute([$slug]);
        if ($stmt->rowCount() > 0) {
            $slug .= '-' . time();
        }

        try {
            $sql = "INSERT INTO trades (name, slug, short_name, description, duration, intake, icon, icon_image, category, pdf_link, notes_link, page_link, display_order, is_active)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $slug, $short_name, $description, $duration, $intake, $icon, $icon_image_path, $category, $pdf_link, $notes_link, $page_link, $display_order, $is_active
            ]);

            setFlash('success', 'Trade added successfully!');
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
            <h3>Add New Trade</h3>
            <p class="text-muted">Create a new trade card for the homepage.</p>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>

                <div class="form-grid">
                    <!-- Trade Name -->
                    <div class="form-group full-width">
                        <label class="form-label">Trade Name <span class="required">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. Electrician" class="form-input">
                    </div>

                    <!-- Short Name -->
                    <div class="form-group">
                        <label class="form-label">Short Name (Code)</label>
                        <input type="text" name="short_name" placeholder="e.g. ELEC" class="form-input">
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="engineering">Engineering</option>
                            <option value="non-engineering">Non-Engineering</option>
                        </select>
                    </div>

                    <!-- Duration -->
                    <div class="form-group">
                        <label class="form-label">Duration</label>
                        <select name="duration" class="form-select">
                            <option value="2 Years">2 Years</option>
                            <option value="1 Year">1 Year</option>
                            <option value="6 Months">6 Months</option>
                        </select>
                    </div>

                    <!-- Intake -->
                    <div class="form-group">
                        <label class="form-label">Intake Capacity</label>
                        <input type="number" name="intake" value="20" min="0" class="form-input">
                    </div>

                    <!-- Description -->
                    <div class="form-group full-width">
                        <label class="form-label">Short Description</label>
                        <textarea name="description" rows="3" placeholder="Brief description for the card..." class="form-textarea"></textarea>
                    </div>

                    <!-- Icon Image -->
                    <div class="form-group">
                        <label class="form-label">Upload Custom Icon (Image)</label>
                        <input type="file" name="icon_image" accept="image/*" class="form-input">
                        <p class="form-hint">Prefer transparent PNG. Overrides Font icon if set.</p>
                    </div>

                    <!-- Icon (Font) -->
                    <div class="form-group">
                        <label class="form-label">Or FontAwesome Icon</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">fa-</span>
                            <input type="text" name="icon" placeholder="bolt" value="cogs" class="form-input with-prefix">
                        </div>
                    </div>

                    <!-- Page Link -->
                    <div class="form-group">
                        <label class="form-label">Detail Page Link</label>
                        <input type="text" name="page_link" placeholder="e.g. /trade-details.php" class="form-input">
                    </div>

                    <!-- Syllabus Link -->
                    <div class="form-group">
                        <label class="form-label">Syllabus Link (PDF/URL)</label>
                        <input type="text" name="pdf_link" placeholder="Full URL or /uploads/..." class="form-input">
                    </div>

                    <!-- Notes Link -->
                    <div class="form-group">
                        <label class="form-label">Notes Link (PDF/URL)</label>
                        <input type="text" name="notes_link" placeholder="Full URL or /uploads/..." class="form-input">
                    </div>

                    <!-- Display Order -->
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" value="0" class="form-input">
                    </div>

                    <!-- Status -->
                    <div class="form-group full-width">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <span>Active (Show on Homepage)</span>
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Trade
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
