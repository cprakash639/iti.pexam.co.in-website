<?php
/**
 * Gallery Management - Edit Image/Video
 * ITI Nawada Admin Panel - Zero CLS Redesign
 * Supports both images and video embeds
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

requireEditPermission('gallery');

$pdo = getDBConnection();

// Get item ID
$id = get('id');
if (!$id) {
    setFlash('error', 'Invalid ID');
    redirect('/admin/gallery/index.php');
}

// Fetch existing item
$stmt = $pdo->prepare("SELECT * FROM gallery_images WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    setFlash('error', 'Item not found');
    redirect('/admin/gallery/index.php');
}

$mediaType = $item['media_type'] ?? 'image';
$pageTitle = 'Edit Gallery ' . ucfirst($mediaType);
$breadcrumb = ['Gallery' => '/admin/gallery/index.php', 'Edit' => null];

require_once __DIR__ . '/../includes/admin-header.php';

// Fetch categories
$categories = $pdo->query("SELECT * FROM gallery_categories WHERE is_active = 1 ORDER BY display_order")->fetchAll();

$errors = [];
$formData = [
    'category_id' => $item['category_id'],
    'media_type' => $mediaType,
    'title' => $item['title'],
    'alt_text' => $item['alt_text'],
    'video_url' => $item['video_url'] ?? '',
    'display_order' => $item['display_order'],
    'is_active' => $item['is_active']
];

/**
 * Validate YouTube/Vimeo URL
 */
function isValidVideoUrl($url) {
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url)) {
        return true;
    }
    if (preg_match('/(?:vimeo\.com\/(?:video\/)?|player\.vimeo\.com\/video\/)(\d+)/', $url)) {
        return true;
    }
    return false;
}

/**
 * Convert URL to embed URL
 */
function getVideoEmbedUrl($url) {
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    if (preg_match('/(?:vimeo\.com\/(?:video\/)?|player\.vimeo\.com\/video\/)(\d+)/', $url, $matches)) {
        return 'https://player.vimeo.com/video/' . $matches[1];
    }
    return $url;
}

/**
 * Get video thumbnail URL
 */
function getVideoThumbnail($url) {
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
        return 'https://img.youtube.com/vi/' . $matches[1] . '/hqdefault.jpg';
    }
    return null;
}

// Handle form submission
if (isPost()) {
    validateCSRF();

    $formData = [
        'category_id' => post('category_id'),
        'media_type' => $mediaType,
        'title' => trim(post('title', '')),
        'alt_text' => trim(post('alt_text', '')),
        'video_url' => trim(post('video_url', '')),
        'display_order' => (int) post('display_order', 0),
        'is_active' => post('is_active') ? 1 : 0
    ];

    // Validation
    if (empty($formData['category_id'])) {
        $errors[] = 'Please select a category';
    }
    if (empty($formData['title'])) {
        $errors[] = 'Title is required';
    }

    // Video URL validation
    if ($mediaType === 'video' && !empty($formData['video_url'])) {
        if (!isValidVideoUrl($formData['video_url'])) {
            $errors[] = 'Please enter a valid YouTube or Vimeo URL';
        }
    }

    if (empty($errors)) {
        $newImagePath = $item['image_path'];
        $newVideoUrl = $item['video_url'];
        $newVideoThumbnail = $item['video_thumbnail'];

        if ($mediaType === 'image') {
            // Check if new image uploaded
            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload = uploadFile($_FILES['image'], GALLERY_UPLOAD_PATH, ALLOWED_IMAGE_TYPES);

                if ($upload['success']) {
                    deleteFile($item['image_path']);
                    $newImagePath = $upload['path'];
                } else {
                    $errors[] = $upload['error'];
                }
            }
        } else {
            // Video - update URL if changed
            if (!empty($formData['video_url']) && $formData['video_url'] !== $item['video_url']) {
                $newVideoUrl = getVideoEmbedUrl($formData['video_url']);
                $newVideoThumbnail = getVideoThumbnail($formData['video_url']);
            }

            // Handle thumbnail upload
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
                $thumbUpload = uploadFile($_FILES['thumbnail'], GALLERY_UPLOAD_PATH, ALLOWED_IMAGE_TYPES);
                if ($thumbUpload['success']) {
                    if ($item['video_thumbnail'] && strpos($item['video_thumbnail'], 'http') !== 0) {
                        deleteFile($item['video_thumbnail']);
                    }
                    $newVideoThumbnail = $thumbUpload['path'];
                    $newImagePath = $newVideoThumbnail;
                }
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("
                UPDATE gallery_images
                SET category_id = ?, title = ?, image_path = ?, video_url = ?, video_thumbnail = ?, alt_text = ?, display_order = ?, is_active = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $formData['category_id'],
                $formData['title'],
                $newImagePath,
                $newVideoUrl,
                $newVideoThumbnail,
                $formData['alt_text'],
                $formData['display_order'],
                $formData['is_active'],
                $id
            ]);

            logActivity('update', 'gallery_images', $id, $formData['title']);

            setFlash('success', ucfirst($mediaType) . ' updated successfully!');
            redirect('/admin/gallery/index.php');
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

            <!-- Media Type Badge -->
            <div class="mb-6">
                <span class="badge <?= $mediaType === 'video' ? 'badge-error' : 'badge-info' ?>">
                    <i class="<?= $mediaType === 'video' ? 'fab fa-youtube' : 'fas fa-image' ?>" style="margin-right: 6px;"></i>
                    <?= ucfirst($mediaType) ?>
                </span>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>

                <!-- Current Media Preview -->
                <div class="form-group">
                    <label class="form-label">Current <?= ucfirst($mediaType) ?></label>
                    <?php if ($mediaType === 'video' && $item['video_url']): ?>
                        <div class="video-preview">
                            <iframe src="<?= h($item['video_url']) ?>"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                        </div>
                    <?php else: ?>
                        <div class="image-preview">
                            <img src="/<?= h($item['image_path']) ?>" alt="<?= h($item['alt_text'] ?: $item['title']) ?>">
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category_id" class="form-label">
                        Category <span class="required">*</span>
                    </label>
                    <select name="category_id" id="category_id" required class="form-select">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $formData['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                <?= h($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Title -->
                <div class="form-group">
                    <label for="title" class="form-label">
                        Title <span class="required">*</span>
                    </label>
                    <input type="text" name="title" id="title" required
                           value="<?= h($formData['title']) ?>"
                           class="form-input">
                </div>

                <?php if ($mediaType === 'image'): ?>
                <!-- Replace Image -->
                <div class="form-group">
                    <label for="image" class="form-label">
                        Replace Image (optional)
                    </label>
                    <div class="upload-area" onclick="document.getElementById('image').click()">
                        <img id="preview" src="" alt="Preview" class="hidden" style="max-height: 200px; margin: 0 auto 16px; border-radius: 8px;">
                        <div id="upload-placeholder">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload a new image</p>
                            <span>JPG, PNG, GIF, WebP (Max 5MB)</span>
                        </div>
                        <input type="file" name="image" id="image" accept="image/*" class="hidden"
                               onchange="previewImage(this, 'preview'); document.getElementById('upload-placeholder').classList.add('hidden')">
                    </div>
                    <p class="form-hint">Leave empty to keep current image</p>
                </div>
                <?php else: ?>
                <!-- Video URL -->
                <div class="form-group">
                    <label for="video_url" class="form-label">
                        Video URL
                    </label>
                    <input type="url" name="video_url" id="video_url"
                           value="<?= h($formData['video_url']) ?>"
                           class="form-input"
                           placeholder="https://www.youtube.com/watch?v=xxxxx">
                    <p class="form-hint">Leave empty to keep current video</p>
                </div>

                <!-- Replace Thumbnail -->
                <div class="form-group">
                    <label for="thumbnail" class="form-label">
                        Replace Thumbnail (optional)
                    </label>
                    <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="form-input">
                </div>
                <?php endif; ?>

                <!-- Alt Text -->
                <div class="form-group">
                    <label for="alt_text" class="form-label">
                        Alt Text / Description
                    </label>
                    <input type="text" name="alt_text" id="alt_text"
                           value="<?= h($formData['alt_text']) ?>"
                           class="form-input"
                           placeholder="Describe the media for accessibility">
                </div>

                <!-- Display Order -->
                <div class="form-group">
                    <label for="display_order" class="form-label">
                        Display Order
                    </label>
                    <input type="number" name="display_order" id="display_order"
                           value="<?= h($formData['display_order']) ?>"
                           class="form-input" style="width: 120px;">
                </div>

                <!-- Active Status -->
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                               <?= $formData['is_active'] ? 'checked' : '' ?>>
                        <span>Active (visible on website)</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="/admin/gallery/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
