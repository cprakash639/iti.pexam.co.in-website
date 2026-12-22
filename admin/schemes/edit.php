<?php
/**
 * Edit Scheme
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();
$id = (int)get('id');

if (!$id) {
    setFlash('error', 'Invalid scheme ID.');
    redirect('/admin/schemes/index.php');
}

// Fetch existing scheme
$stmt = $pdo->prepare("SELECT * FROM schemes WHERE id = ?");
$stmt->execute([$id]);
$scheme = $stmt->fetch();

if (!$scheme) {
    setFlash('error', 'Scheme not found.');
    redirect('/admin/schemes/index.php');
}

$pageTitle = 'Edit Scheme';
$breadcrumb = ['Schemes' => '/admin/schemes/index.php', 'Edit' => null];

require_once __DIR__ . '/../includes/admin-header.php';

if (isPost()) {
    validateCSRF();

    $name = trim(post('name'));
    $description = trim(post('description'));
    $icon = post('icon') ?: 'fa-check-circle';
    $eligibility = trim(post('eligibility'));
    $benefits = trim(post('benefits'));
    $link = post('link');
    $display_order = (int)post('display_order');
    $is_active = post('is_active') ? 1 : 0;

    // Handle Icon Image Upload with auto-compression
    $icon_image_path = $scheme['icon_image'];
    if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'svg', 'webp'];
        $filename = $_FILES['icon_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $uploadDir = __DIR__ . '/../../uploads/icons/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFilename = 'scheme_' . uniqid() . '.' . $ext;
            $destPath = $uploadDir . $newFilename;
            $uploaded = false;

            // Compress if image is over 200KB (skip SVG)
            if ($ext !== 'svg' && $_FILES['icon_image']['size'] > 204800) {
                $uploaded = compressImage($_FILES['icon_image']['tmp_name'], $destPath, 204800);
            } else {
                $uploaded = move_uploaded_file($_FILES['icon_image']['tmp_name'], $destPath);
            }

            if ($uploaded) {
                if ($scheme['icon_image'] && file_exists(__DIR__ . '/../../' . $scheme['icon_image'])) {
                    @unlink(__DIR__ . '/../../' . $scheme['icon_image']);
                }
                $icon_image_path = 'uploads/icons/' . $newFilename;
            }
        } else {
            setFlash('error', 'Invalid file type. Only JPG, PNG, SVG, WEBP allowed.');
            $error = true;
        }
    }

    if (empty($name)) {
        setFlash('error', 'Scheme name is required.');
    } elseif (isset($error)) {
        // already set flash
    } else {
        try {
            $sql = "UPDATE schemes SET
                    name = ?, description = ?, icon = ?, icon_image = ?, eligibility = ?, benefits = ?,
                    link = ?, display_order = ?, is_active = ?, updated_at = NOW()
                    WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $description, $icon, $icon_image_path, $eligibility, $benefits,
                $link, $display_order, $is_active, $id
            ]);

            setFlash('success', 'Scheme updated successfully!');
            redirect('/admin/schemes/index.php');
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
            <h3>Edit Scheme: <?= h($scheme['name']) ?></h3>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>

                <div class="form-grid">
                    <!-- Name -->
                    <div class="form-group full-width">
                        <label class="form-label">Scheme Name <span class="required">*</span></label>
                        <input type="text" name="name" required value="<?= h($scheme['name']) ?>" class="form-input">
                    </div>

                    <!-- Description -->
                    <div class="form-group full-width">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-textarea"><?= h($scheme['description']) ?></textarea>
                    </div>

                    <!-- Icon Image -->
                    <div class="form-group">
                        <label class="form-label">Upload Custom Icon (Image)</label>
                        <?php if (!empty($scheme['icon_image'])): ?>
                            <div class="current-icon-preview">
                                <img src="/<?= h($scheme['icon_image']) ?>" alt="Current Icon">
                                <span class="badge badge-success">Current Image</span>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="icon_image" accept="image/*" class="form-input">
                        <p class="form-hint">Upload to replace current icon/image.</p>
                    </div>

                    <!-- Icon -->
                    <div class="form-group">
                        <label class="form-label">Or FontAwesome Icon</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">fa-</span>
                            <input type="text" name="icon" value="<?= h(str_replace('fa-', '', $scheme['icon'])) ?>" class="form-input with-prefix">
                        </div>
                    </div>

                    <!-- Link -->
                    <div class="form-group">
                        <label class="form-label">Learn More Link</label>
                        <input type="text" name="link" value="<?= h($scheme['link']) ?>" class="form-input">
                    </div>

                    <!-- Eligibility -->
                    <div class="form-group">
                        <label class="form-label">Eligibility</label>
                        <input type="text" name="eligibility" value="<?= h($scheme['eligibility']) ?>" class="form-input">
                    </div>

                    <!-- Benefits -->
                    <div class="form-group">
                        <label class="form-label">Benefits</label>
                        <input type="text" name="benefits" value="<?= h($scheme['benefits']) ?>" class="form-input">
                    </div>

                    <!-- Display Order -->
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" value="<?= h($scheme['display_order']) ?>" class="form-input">
                    </div>

                    <!-- Status -->
                    <div class="form-group full-width">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_active" id="is_active" value="1" <?= $scheme['is_active'] ? 'checked' : '' ?>>
                            <span>Active (Show on Homepage)</span>
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Scheme
                    </button>
                    <a href="/admin/schemes/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
