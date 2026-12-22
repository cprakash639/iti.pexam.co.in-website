<?php
/**
 * Gallery Management - Add Image/Video
 * ITI Nawada Admin Panel - Zero CLS Redesign
 * Supports both images and video embeds (YouTube/Vimeo)
 * Supports Multi-Image Upload
 */

$pageTitle = 'Add Gallery Item';
$breadcrumb = ['Gallery' => '/admin/gallery/index.php', 'Add' => null];

require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../../config/database.php';

requireEditPermission('gallery');

$pdo = getDBConnection();

// Fetch categories
$categories = $pdo->query("SELECT * FROM gallery_categories WHERE is_active = 1 ORDER BY display_order")->fetchAll();

$errors = [];
$formData = [
    'category_id' => '',
    'media_type' => 'image',
    'title' => '',
    'alt_text' => '',
    'video_url' => '',
    'display_order' => 0,
    'is_active' => 1
];

// Handle form submission
if (isPost()) {
    validateCSRF();

    $formData = [
        'category_id' => post('category_id'),
        'media_type' => post('media_type', 'image'),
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

    // Media type specific validation
    if ($formData['media_type'] === 'image') {
        if (!isset($_FILES['images']) || empty($_FILES['images']['name'][0])) {
            $errors[] = 'Please select at least one image to upload';
        }
    } else {
        if (empty($formData['video_url'])) {
            $errors[] = 'Video URL is required';
        } elseif (!isValidVideoUrl($formData['video_url'])) {
            $errors[] = 'Please enter a valid YouTube or Vimeo URL';
        }
    }

    // Process upload
    if (empty($errors)) {
        if ($formData['media_type'] === 'image') {
            // Multi-Image Upload
            $successCount = 0;
            $files = $_FILES['images'];
            $fileCount = count($files['name']);

            for ($i = 0; $i < $fileCount; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $singleFile = [
                        'name' => $files['name'][$i],
                        'type' => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error' => $files['error'][$i],
                        'size' => $files['size'][$i]
                    ];

                    $upload = uploadFile($singleFile, GALLERY_UPLOAD_PATH, ALLOWED_IMAGE_TYPES);
                    if ($upload['success']) {
                        $imagePath = $upload['path'];

                        $stmt = $pdo->prepare("
                            INSERT INTO gallery_images (category_id, media_type, title, image_path, alt_text, display_order, is_active)
                            VALUES (?, ?, ?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([
                            $formData['category_id'],
                            'image',
                            $formData['title'],
                            $imagePath,
                            $formData['alt_text'],
                            $formData['display_order'],
                            $formData['is_active']
                        ]);
                        $successCount++;
                    }
                }
            }

            if ($successCount > 0) {
                logActivity('create', 'gallery_images', 0, "Users added $successCount images with title: " . $formData['title']);
                setFlash('success', "$successCount Image(s) added successfully!");
                redirect('/admin/gallery/index.php');
            } else {
                $errors[] = 'Failed to upload images. Please check file headers and size.';
            }

        } else {
            // Video - get embed URL and thumbnail
            $videoUrl = getVideoEmbedUrl($formData['video_url']);
            $videoThumbnail = getVideoThumbnail($formData['video_url']);

            // Handle optional thumbnail upload
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
                $thumbUpload = uploadFile($_FILES['thumbnail'], GALLERY_UPLOAD_PATH, ALLOWED_IMAGE_TYPES);
                if ($thumbUpload['success']) {
                    $videoThumbnail = $thumbUpload['path'];
                }
            }

            $imagePath = $videoThumbnail ?: 'pic/video-placeholder.jpg';

            $stmt = $pdo->prepare("
                INSERT INTO gallery_images (category_id, media_type, title, image_path, video_url, video_thumbnail, alt_text, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $formData['category_id'],
                $formData['media_type'],
                $formData['title'],
                $imagePath,
                $videoUrl,
                $videoThumbnail,
                $formData['alt_text'],
                $formData['display_order'],
                $formData['is_active']
            ]);

            $newId = $pdo->lastInsertId();
            logActivity('create', 'gallery_images', $newId, $formData['title']);

            setFlash('success', 'Video added successfully!');
            redirect('/admin/gallery/index.php');
        }
    }
}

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

                <!-- Media Type Toggle -->
                <div class="form-group">
                    <label class="form-label">
                        Media Type <span class="required">*</span>
                    </label>
                    <div class="media-type-toggle">
                        <label class="media-type-option <?= $formData['media_type'] === 'image' ? 'active' : '' ?>">
                            <input type="radio" name="media_type" value="image"
                                   <?= $formData['media_type'] === 'image' ? 'checked' : '' ?>
                                   onchange="toggleMediaType(this.value)">
                            <i class="fas fa-image"></i>
                            <span class="media-type-label">Image(s)</span>
                            <span class="media-type-hint">Upload Multiple JPG, PNG, WebP</span>
                        </label>
                        <label class="media-type-option video <?= $formData['media_type'] === 'video' ? 'active' : '' ?>">
                            <input type="radio" name="media_type" value="video"
                                   <?= $formData['media_type'] === 'video' ? 'checked' : '' ?>
                                   onchange="toggleMediaType(this.value)">
                            <i class="fab fa-youtube"></i>
                            <span class="media-type-label">Video</span>
                            <span class="media-type-hint">YouTube or Vimeo link</span>
                        </label>
                    </div>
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
                    <p class="form-hint">
                        <a href="/admin/gallery/categories/add.php" style="color: var(--primary-600);">
                            <i class="fas fa-plus"></i> Create new category
                        </a>
                    </p>
                </div>

                <!-- Title -->
                <div class="form-group">
                    <label for="title" class="form-label">
                        Title / Album Name <span class="required">*</span>
                    </label>
                    <input type="text" name="title" id="title" required
                           value="<?= h($formData['title']) ?>"
                           class="form-input"
                           placeholder="e.g., Electrician Workshop Training">
                </div>

                <!-- Image Upload Section -->
                <div id="image-upload-section" class="form-group <?= $formData['media_type'] !== 'image' ? 'hidden' : '' ?>">
                    <label for="images" class="form-label">
                        Images <span class="required">*</span>
                    </label>
                    <div class="upload-area" onclick="document.getElementById('images').click()">
                        <div id="upload-placeholder">
                            <i class="fas fa-images"></i>
                            <p>Click to upload multiple images</p>
                            <span>JPG, PNG, GIF, WebP (Max 5MB each)</span>
                        </div>
                        <input type="file" name="images[]" id="images" accept="image/*" multiple class="hidden">
                        <div id="file-count" class="file-count"></div>
                    </div>
                </div>

                <!-- Video URL Section -->
                <div id="video-url-section" class="form-group <?= $formData['media_type'] !== 'video' ? 'hidden' : '' ?>">
                    <label for="video_url" class="form-label">
                        Video URL <span class="required">*</span>
                    </label>
                    <input type="url" name="video_url" id="video_url"
                           value="<?= h($formData['video_url']) ?>"
                           class="form-input"
                           placeholder="https://www.youtube.com/watch?v=xxxxx">
                    <p class="form-hint">
                        <i class="fab fa-youtube" style="color: #ef4444;"></i> YouTube or
                        <i class="fab fa-vimeo" style="color: #3b82f6;"></i> Vimeo links supported
                    </p>

                    <!-- Optional thumbnail for video -->
                    <div style="margin-top: 16px;">
                        <label for="thumbnail" class="form-label">
                            Custom Thumbnail (Optional)
                        </label>
                        <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="form-input">
                        <p class="form-hint">Leave empty to use YouTube/Vimeo thumbnail</p>
                    </div>
                </div>

                <!-- Alt Text -->
                <div class="form-group">
                    <label for="alt_text" class="form-label">
                        Alt Text / Description
                    </label>
                    <input type="text" name="alt_text" id="alt_text"
                           value="<?= h($formData['alt_text']) ?>"
                           class="form-input"
                           placeholder="Describe the image/video for accessibility">
                    <p class="form-hint">Used for accessibility and SEO</p>
                </div>

                <!-- Display Order -->
                <div class="form-group">
                    <label for="display_order" class="form-label">
                        Display Order
                    </label>
                    <input type="number" name="display_order" id="display_order"
                           value="<?= h($formData['display_order']) ?>"
                           class="form-input" style="width: 120px;">
                    <p class="form-hint">Lower numbers appear first</p>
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
                        <i class="fas fa-save"></i> Save
                    </button>
                    <a href="/admin/gallery/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleMediaType(type) {
    const imageSection = document.getElementById('image-upload-section');
    const videoSection = document.getElementById('video-url-section');
    const videoInput = document.getElementById('video_url');

    // Toggle active state on options
    document.querySelectorAll('.media-type-option').forEach(el => {
        el.classList.remove('active');
    });
    document.querySelector('input[name="media_type"]:checked').parentElement.classList.add('active');

    if (type === 'image') {
        imageSection.classList.remove('hidden');
        videoSection.classList.add('hidden');
        videoInput.required = false;
    } else {
        imageSection.classList.add('hidden');
        videoSection.classList.remove('hidden');
        document.getElementById('images').value = '';
        videoInput.required = true;
    }
}

// File count display
document.getElementById('images').addEventListener('change', function() {
    const count = this.files.length;
    const countDisplay = document.getElementById('file-count');
    if (count > 0) {
        countDisplay.textContent = count + ' file(s) selected';
        countDisplay.style.display = 'block';
    } else {
        countDisplay.style.display = 'none';
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const checkedType = document.querySelector('input[name="media_type"]:checked');
    if (checkedType) {
        toggleMediaType(checkedType.value);
    }
});
</script>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
