<?php
/**
 * Notice Management - Edit Notice
 * ITI Nawada Admin Panel - Zero CLS Redesign
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

$pdo = getDBConnection();
ensureHomepagePopupColumnExists();

// Get notice ID
$id = get('id');
if (!$id) {
    setFlash('error', 'Invalid notice ID');
    redirect('/admin/notices/index.php');
}

// Fetch existing notice
$stmt = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
$stmt->execute([$id]);
$notice = $stmt->fetch();

if (!$notice) {
    setFlash('error', 'Notice not found');
    redirect('/admin/notices/index.php');
}

$pageTitle = 'Edit Notice';
$breadcrumb = ['Notices' => '/admin/notices/index.php', 'Edit Notice' => null];

require_once __DIR__ . '/../includes/admin-header.php';

$errors = [];
$formData = [
    'title' => $notice['title'],
    'content' => $notice['content'],
    'publish_date' => $notice['publish_date'],
    'attachment_type' => $notice['attachment_type'],
    'is_new' => $notice['is_new'],
    'show_on_homepage' => $notice['show_on_homepage'],
    'show_as_popup' => $notice['show_as_popup'] ?? 0,
    'is_active' => $notice['is_active']
];

// Handle form submission
if (isPost()) {
    // Verify CSRF
    if (!verifyCSRFToken(post('csrf_token'))) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $formData = [
            'title' => trim(post('title', '')),
            'content' => trim(post('content', '')),
            'publish_date' => post('publish_date', date('Y-m-d')),
            'attachment_type' => post('attachment_type', 'none'),
            'is_new' => post('is_new') ? 1 : 0,
            'show_on_homepage' => post('show_on_homepage') ? 1 : 0,
            'show_as_popup' => post('show_as_popup') ? 1 : 0,
            'is_active' => post('is_active') ? 1 : 0
        ];

        // Validation
        if (empty($formData['title'])) {
            $errors[] = 'Title is required';
        }
        if (empty($formData['publish_date'])) {
            $errors[] = 'Publish date is required';
        }

        if (empty($errors)) {
            $attachmentPath = $notice['attachment_path'];

            // Handle remove attachment
            if (post('remove_attachment') && $notice['attachment_path']) {
                deleteFile($notice['attachment_path']);
                $attachmentPath = null;
                $formData['attachment_type'] = 'none';
            }
            // Handle new attachment upload
            elseif ($formData['attachment_type'] !== 'none' && isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
                $allowedTypes = $formData['attachment_type'] === 'pdf' ? ALLOWED_PDF_TYPES : ALLOWED_IMAGE_TYPES;
                $upload = uploadFile($_FILES['attachment'], NOTICE_UPLOAD_PATH, $allowedTypes);

                if ($upload['success']) {
                    // Delete old attachment
                    if ($notice['attachment_path']) {
                        deleteFile($notice['attachment_path']);
                    }
                    $attachmentPath = $upload['path'];
                } else {
                    $errors[] = $upload['error'];
                }
            }
            // If changing to 'none', remove existing attachment
            elseif ($formData['attachment_type'] === 'none' && $notice['attachment_path']) {
                deleteFile($notice['attachment_path']);
                $attachmentPath = null;
            }

            if (empty($errors)) {
                // Update database
                $stmt = $pdo->prepare("
                    UPDATE notices
                    SET title = ?, content = ?, publish_date = ?, attachment_type = ?, attachment_path = ?,
                        is_new = ?, show_on_homepage = ?, show_as_popup = ?, is_active = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $formData['title'],
                    $formData['content'],
                    $formData['publish_date'],
                    $formData['attachment_type'],
                    $attachmentPath,
                    $formData['is_new'],
                    $formData['show_on_homepage'],
                    $formData['show_as_popup'],
                    $formData['is_active'],
                    $id
                ]);

                setFlash('success', 'Notice updated successfully!');
                redirect('/admin/notices/index.php');
            }
        }
    }
}
?>

<!-- Form Card -->
<div class="form-container">
    <div class="card">
        <div class="card-body">
            <?php if (!empty($errors)): ?>
                <div class="error-box mb-6">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= h($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>

                <!-- Title -->
                <div class="form-group">
                    <label for="title" class="form-label">
                        Title <span class="required">*</span>
                    </label>
                    <input type="text" name="title" id="title" required
                           value="<?= h($formData['title']) ?>"
                           class="form-input">
                </div>

                <!-- Content -->
                <div class="form-group">
                    <label for="content" class="form-label">
                        Content (Optional)
                    </label>
                    <textarea name="content" id="content" rows="4"
                              class="form-textarea"><?= h($formData['content']) ?></textarea>
                </div>

                <!-- Publish Date -->
                <div class="form-group">
                    <label for="publish_date" class="form-label">
                        Publish Date <span class="required">*</span>
                    </label>
                    <input type="date" name="publish_date" id="publish_date" required
                           value="<?= h($formData['publish_date']) ?>"
                           class="form-input" style="width: 200px;">
                </div>

                <!-- Current Attachment -->
                <?php if ($notice['attachment_path']): ?>
                <div class="form-group">
                    <label class="form-label">Current Attachment</label>
                    <div class="current-attachment">
                        <div class="attachment-preview">
                            <?php if ($notice['attachment_type'] === 'pdf'): ?>
                                <div class="attachment-icon pdf">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                            <?php else: ?>
                                <img src="/<?= h($notice['attachment_path']) ?>" alt="Attachment">
                            <?php endif; ?>
                            <div class="attachment-info">
                                <p class="attachment-name"><?= basename($notice['attachment_path']) ?></p>
                                <a href="/<?= h($notice['attachment_path']) ?>" target="_blank" class="attachment-link">
                                    View Attachment
                                </a>
                            </div>
                        </div>
                        <label class="remove-attachment">
                            <input type="checkbox" name="remove_attachment" value="1">
                            <span>Remove</span>
                        </label>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Attachment Type -->
                <div class="form-group">
                    <label class="form-label">
                        <?= $notice['attachment_path'] ? 'Replace Attachment' : 'Attachment' ?>
                    </label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="attachment_type" value="none"
                                   <?= $formData['attachment_type'] === 'none' ? 'checked' : '' ?>
                                   onchange="toggleAttachment()">
                            <span>No Attachment</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="attachment_type" value="pdf"
                                   <?= $formData['attachment_type'] === 'pdf' ? 'checked' : '' ?>
                                   onchange="toggleAttachment()">
                            <span><i class="fas fa-file-pdf" style="color: var(--error-border); margin-right: 4px;"></i> PDF</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="attachment_type" value="image"
                                   <?= $formData['attachment_type'] === 'image' ? 'checked' : '' ?>
                                   onchange="toggleAttachment()">
                            <span><i class="fas fa-image" style="color: var(--primary-600); margin-right: 4px;"></i> Image</span>
                        </label>
                    </div>
                </div>

                <!-- Attachment Upload -->
                <div id="attachment-upload" class="form-group <?= $formData['attachment_type'] === 'none' ? 'hidden' : '' ?>">
                    <label for="attachment" class="form-label">
                        Upload New File
                    </label>
                    <div class="upload-area" onclick="document.getElementById('attachment').click()">
                        <div id="file-info" class="hidden">
                            <i class="fas fa-check-circle" style="color: var(--success-border); font-size: 24px; margin-bottom: 8px;"></i>
                            <p class="font-medium text-primary" id="file-name"></p>
                        </div>
                        <div id="upload-placeholder">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload</p>
                            <span id="allowed-types">
                                <?= $formData['attachment_type'] === 'pdf' ? 'PDF files only' : 'JPG, PNG, GIF, WebP' ?> (Max 5MB)
                            </span>
                        </div>
                        <input type="file" name="attachment" id="attachment" class="hidden"
                               accept="<?= $formData['attachment_type'] === 'pdf' ? '.pdf' : 'image/*' ?>"
                               onchange="showFileName(this)">
                    </div>
                    <p class="form-hint">Leave empty to keep current attachment</p>
                </div>

                <!-- Options -->
                <div class="form-group" style="border-top: 1px solid var(--border-color); padding-top: 20px;">
                    <div class="checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_new" id="is_new" value="1"
                                   <?= $formData['is_new'] ? 'checked' : '' ?>>
                            <span>Show as NEW</span>
                            <small>(displays red badge)</small>
                        </label>

                        <label class="checkbox-label">
                            <input type="checkbox" name="show_on_homepage" id="show_on_homepage" value="1"
                                   <?= $formData['show_on_homepage'] ? 'checked' : '' ?>>
                            <span>Show on Homepage</span>
                        </label>

                        <label class="checkbox-label">
                            <input type="checkbox" name="show_as_popup" id="show_as_popup" value="1"
                                   <?= $formData['show_as_popup'] ? 'checked' : '' ?>>
                            <span>Publish as Popup</span>
                            <small>(shows as modal on homepage)</small>
                        </label>

                        <label class="checkbox-label">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   <?= $formData['is_active'] ? 'checked' : '' ?>>
                            <span>Active</span>
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Notice
                    </button>
                    <a href="/admin/notices/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleAttachment() {
    const type = document.querySelector('input[name="attachment_type"]:checked').value;
    const uploadDiv = document.getElementById('attachment-upload');
    const fileInput = document.getElementById('attachment');
    const allowedTypes = document.getElementById('allowed-types');

    if (type === 'none') {
        uploadDiv.classList.add('hidden');
    } else {
        uploadDiv.classList.remove('hidden');
        if (type === 'pdf') {
            fileInput.setAttribute('accept', '.pdf');
            allowedTypes.textContent = 'PDF files only (Max 5MB)';
        } else {
            fileInput.setAttribute('accept', 'image/*');
            allowedTypes.textContent = 'JPG, PNG, GIF, WebP (Max 5MB)';
        }
    }
}

function showFileName(input) {
    const fileInfo = document.getElementById('file-info');
    const fileName = document.getElementById('file-name');
    const placeholder = document.getElementById('upload-placeholder');

    if (input.files && input.files[0]) {
        fileName.textContent = input.files[0].name;
        fileInfo.classList.remove('hidden');
        placeholder.classList.add('hidden');
    }
}
</script>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
