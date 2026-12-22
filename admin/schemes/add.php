<?php
/**
 * Add Scheme
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

$pageTitle = 'Add Scheme';
$breadcrumb = ['Schemes' => '/admin/schemes/index.php', 'Add' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();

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

    if (empty($name)) {
        setFlash('error', 'Scheme name is required.');
    } else {
        try {
            $sql = "INSERT INTO schemes (name, description, icon, eligibility, benefits, link, display_order, is_active)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $description, $icon, $eligibility, $benefits, $link, $display_order, $is_active
            ]);

            setFlash('success', 'Scheme added successfully!');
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
            <h3>Add New Scheme</h3>
            <p class="text-muted">Add a government initiative or scheme card.</p>
        </div>
        <div class="card-body">
            <form method="POST">
                <?= csrfField() ?>

                <div class="form-grid">
                    <!-- Name -->
                    <div class="form-group full-width">
                        <label class="form-label">Scheme Name <span class="required">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. PMKVY" class="form-input">
                    </div>

                    <!-- Description -->
                    <div class="form-group full-width">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" placeholder="Brief details..." class="form-textarea"></textarea>
                    </div>

                    <!-- Icon -->
                    <div class="form-group">
                        <label class="form-label">FontAwesome Icon</label>
                        <div class="input-prefix-group">
                            <span class="input-prefix">fa-</span>
                            <input type="text" name="icon" placeholder="award" value="check-circle" class="form-input with-prefix">
                        </div>
                    </div>

                    <!-- Link -->
                    <div class="form-group">
                        <label class="form-label">Learn More Link</label>
                        <input type="text" name="link" placeholder="https://..." class="form-input">
                    </div>

                    <!-- Eligibility -->
                    <div class="form-group">
                        <label class="form-label">Eligibility (Optional)</label>
                        <input type="text" name="eligibility" placeholder="e.g. 10th Pass" class="form-input">
                    </div>

                    <!-- Benefits -->
                    <div class="form-group">
                        <label class="form-label">Benefits (Optional)</label>
                        <input type="text" name="benefits" placeholder="e.g. Certification, Stipend" class="form-input">
                    </div>

                    <!-- Display Order -->
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" value="0" class="form-input">
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label class="checkbox-label" style="margin-top: 32px;">
                            <input type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <span>Active (Show on Homepage)</span>
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Scheme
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
