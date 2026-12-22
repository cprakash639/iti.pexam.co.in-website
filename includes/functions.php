<?php
/**
 * Helper Functions
 * ITI Nawada Admin Panel
 */

/**
 * Sanitize output for HTML display
 * @param string $string
 * @return string
 */
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get CSRF token input field
 * @return string
 */
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}

/**
 * Set flash message
 * @param string $type success|error|warning|info
 * @param string $message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 * @return array|null
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message HTML (CLS-safe with new design system)
 * @return string
 */
function displayFlash() {
    $flash = getFlash();
    if (!$flash) return '';

    $icons = [
        'success' => 'fa-check-circle',
        'error' => 'fa-exclamation-circle',
        'warning' => 'fa-exclamation-triangle',
        'info' => 'fa-info-circle'
    ];

    $type = $flash['type'] ?? 'info';
    $icon = $icons[$type] ?? $icons['info'];

    return '<div class="flash-message ' . h($type) . '" role="alert">
        <i class="fas ' . $icon . '"></i>
        <span>' . h($flash['message']) . '</span>
    </div>';
}

/**
 * Format file size for display
 * @param int $bytes
 * @return string
 */
function formatFileSize($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    }
    return $bytes . ' bytes';
}

/**
 * Format date for display
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Compress image to target size (default 200KB)
 * Supports JPEG, PNG, WebP, and GIF
 * @param string $sourcePath Path to source image
 * @param string $destPath Path to save compressed image
 * @param int $targetSize Target file size in bytes (default 200KB)
 * @param int $maxWidth Maximum width (optional, for resizing)
 * @return bool Success status
 */
function compressImage($sourcePath, $destPath, $targetSize = 204800, $maxWidth = 1920) {
    // Check if GD library is available
    if (!extension_loaded('gd')) {
        // If GD not available, just copy the file
        return copy($sourcePath, $destPath);
    }

    // Get image info
    $imageInfo = @getimagesize($sourcePath);
    if (!$imageInfo) {
        return copy($sourcePath, $destPath);
    }

    $mimeType = $imageInfo['mime'];
    $width = $imageInfo[0];
    $height = $imageInfo[1];

    // Create image resource based on type
    switch ($mimeType) {
        case 'image/jpeg':
            $image = @imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $image = @imagecreatefrompng($sourcePath);
            break;
        case 'image/gif':
            $image = @imagecreatefromgif($sourcePath);
            break;
        case 'image/webp':
            $image = @imagecreatefromwebp($sourcePath);
            break;
        default:
            // Unsupported format, just copy
            return copy($sourcePath, $destPath);
    }

    if (!$image) {
        return copy($sourcePath, $destPath);
    }

    // Resize if width exceeds max
    if ($width > $maxWidth) {
        $ratio = $maxWidth / $width;
        $newWidth = $maxWidth;
        $newHeight = (int)($height * $ratio);

        $resized = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency for PNG and GIF
        if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);
        $image = $resized;
        $width = $newWidth;
        $height = $newHeight;
    }

    // For JPEG/WebP: progressively reduce quality until under target size
    if ($mimeType === 'image/jpeg' || $mimeType === 'image/webp') {
        $quality = 90;
        $minQuality = 30;

        while ($quality >= $minQuality) {
            // Save to temp file to check size
            $tempFile = $destPath . '.tmp';

            if ($mimeType === 'image/jpeg') {
                imagejpeg($image, $tempFile, $quality);
            } else {
                imagewebp($image, $tempFile, $quality);
            }

            $fileSize = filesize($tempFile);

            if ($fileSize <= $targetSize) {
                rename($tempFile, $destPath);
                imagedestroy($image);
                return true;
            }

            unlink($tempFile);
            $quality -= 10;
        }

        // If still too large at min quality, save anyway
        if ($mimeType === 'image/jpeg') {
            imagejpeg($image, $destPath, $minQuality);
        } else {
            imagewebp($image, $destPath, $minQuality);
        }
    }
    // For PNG: try compression levels and convert to JPEG if still too large
    elseif ($mimeType === 'image/png') {
        // First try PNG compression
        imagesavealpha($image, true);
        imagepng($image, $destPath, 9); // Max compression

        if (filesize($destPath) > $targetSize) {
            // Convert to JPEG for better compression
            $jpegPath = preg_replace('/\.png$/i', '.jpg', $destPath);

            // Create white background for transparency
            $jpegImage = imagecreatetruecolor($width, $height);
            $white = imagecolorallocate($jpegImage, 255, 255, 255);
            imagefilledrectangle($jpegImage, 0, 0, $width, $height, $white);
            imagecopy($jpegImage, $image, 0, 0, 0, 0, $width, $height);

            $quality = 85;
            while ($quality >= 30) {
                imagejpeg($jpegImage, $jpegPath, $quality);
                if (filesize($jpegPath) <= $targetSize) {
                    imagedestroy($jpegImage);
                    unlink($destPath);
                    rename($jpegPath, $destPath);
                    imagedestroy($image);
                    return true;
                }
                $quality -= 10;
            }
            imagedestroy($jpegImage);
            if (file_exists($jpegPath)) unlink($jpegPath);
        }
    }
    // For GIF: just save as-is (GIF compression is limited)
    elseif ($mimeType === 'image/gif') {
        imagegif($image, $destPath);
    }

    imagedestroy($image);
    return file_exists($destPath);
}

/**
 * Upload file with validation and automatic image compression
 * @param array $file $_FILES array element
 * @param string $destination Directory path
 * @param array $allowedTypes Allowed MIME types
 * @param int $maxSize Max file size in bytes
 * @param bool $compressImages Whether to compress images to under 200KB
 * @return array ['success' => bool, 'path' => string|null, 'error' => string|null]
 */
function uploadFile($file, $destination, $allowedTypes, $maxSize = null, $compressImages = true) {
    $maxSize = $maxSize ?? MAX_FILE_SIZE;

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds server limit',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds form limit',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file',
            UPLOAD_ERR_EXTENSION => 'Upload blocked by extension'
        ];
        return [
            'success' => false,
            'error' => $errors[$file['error']] ?? 'Unknown upload error'
        ];
    }

    // Validate file size (before compression)
    if ($file['size'] > $maxSize) {
        return [
            'success' => false,
            'error' => 'File too large. Maximum size: ' . formatFileSize($maxSize)
        ];
    }

    // Validate MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        return [
            'success' => false,
            'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)
        ];
    }

    // Create destination directory if it doesn't exist
    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }

    // Generate unique filename
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = uniqid('', true) . '.' . $extension;
    $fullPath = rtrim($destination, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

    // Check if this is an image that should be compressed
    $imageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $isImage = in_array($mimeType, $imageTypes);

    if ($isImage && $compressImages && $file['size'] > 204800) {
        // Compress image to under 200KB
        if (compressImage($file['tmp_name'], $fullPath, 204800)) {
            // Return relative path for storage
            $relativePath = str_replace(BASE_PATH, '', $fullPath);
            $relativePath = str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);
            return [
                'success' => true,
                'path' => $relativePath,
                'filename' => $filename,
                'compressed' => true,
                'original_size' => $file['size'],
                'final_size' => filesize($fullPath)
            ];
        }
    }

    // Move uploaded file (for non-images or small images)
    if (move_uploaded_file($file['tmp_name'], $fullPath)) {
        // Return relative path for storage
        $relativePath = str_replace(BASE_PATH, '', $fullPath);
        $relativePath = str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);
        return [
            'success' => true,
            'path' => $relativePath,
            'filename' => $filename
        ];
    }

    return [
        'success' => false,
        'error' => 'Failed to move uploaded file'
    ];
}

/**
 * Delete file from uploads
 * @param string $relativePath
 * @return bool
 */
function deleteFile($relativePath) {
    if (empty($relativePath)) return false;

    $fullPath = BASE_PATH . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (file_exists($fullPath) && is_file($fullPath)) {
        return unlink($fullPath);
    }

    return false;
}

/**
 * Generate slug from string
 * @param string $string
 * @return string
 */
function slugify($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Redirect to URL
 * @param string $url
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Check if request is POST
 * @return bool
 */
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Get POST value safely
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function post($key, $default = null) {
    return $_POST[$key] ?? $default;
}

/**
 * Get GET value safely
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function get($key, $default = null) {
    return $_GET[$key] ?? $default;
}

// =============================================
// DYNAMIC SITE CONTENT FUNCTIONS
// =============================================

/**
 * Get a single setting value
 * @param string $key Setting key
 * @param string $default Default value if not found
 * @return string
 */
function getSetting($key, $default = '') {
    static $settings = null;

    // Cache all settings on first call
    if ($settings === null) {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
            $settings = [];
            while ($row = $stmt->fetch()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Exception $e) {
            $settings = [];
        }
    }

    return $settings[$key] ?? $default;
}

/**
 * Get multiple settings by category
 * @param string $category
 * @return array
 */
function getSettingsByCategory($category) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT setting_key, setting_value FROM site_settings WHERE category = ?");
        $stmt->execute([$category]);
        
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get active homepage sliders
 * @return array
 */
function getSliders() {
    try {
        $pdo = getDBConnection();
        return $pdo->query("
            SELECT * FROM homepage_sliders 
            WHERE is_active = 1 
            ORDER BY display_order, id
        ")->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get a specific homepage section
 * @param string $key Section key
 * @return array|null
 */
function getSection($key) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM homepage_sections WHERE section_key = ? AND is_active = 1");
        $stmt->execute([$key]);
        return $stmt->fetch() ?: null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Get all active homepage sections
 * @return array
 */
function getAllSections() {
    try {
        $pdo = getDBConnection();
        return $pdo->query("
            SELECT * FROM homepage_sections 
            WHERE is_active = 1 
            ORDER BY display_order
        ")->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get active trades for homepage
 * @param string|null $category Filter by category (engineering/non-engineering)
 * @return array
 */
function getTrades($category = null) {
    try {
        $pdo = getDBConnection();
        
        if ($category) {
            $stmt = $pdo->prepare("
                SELECT * FROM trades 
                WHERE is_active = 1 AND category = ?
                ORDER BY display_order, name
            ");
            $stmt->execute([$category]);
            return $stmt->fetchAll();
        }
        
        return $pdo->query("
            SELECT * FROM trades 
            WHERE is_active = 1 
            ORDER BY display_order, name
        ")->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get active schemes for homepage
 * @return array
 */
function getSchemes() {
    try {
        $pdo = getDBConnection();
        return $pdo->query("
            SELECT * FROM schemes 
            WHERE is_active = 1 
            ORDER BY display_order, name
        ")->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get footer settings
 * @return array
 */
function getFooterSettings() {
    $contact = getSettingsByCategory('contact');
    $social = getSettingsByCategory('social');
    $footer = getSettingsByCategory('footer');

    return [
        'copyright' => $footer['footer_copyright'] ?? '© ' . date('Y') . ' ITI Nawada',
        'disclaimer' => $footer['footer_disclaimer'] ?? '',
        'email' => $contact['contact_email'] ?? '',
        'phone' => $contact['contact_phone'] ?? '',
        'address' => $contact['contact_address'] ?? '',
        'facebook' => $social['social_facebook'] ?? '',
        'twitter' => $social['social_twitter'] ?? '',
        'youtube' => $social['social_youtube'] ?? '',
        'instagram' => $social['social_instagram'] ?? '',
        'linkedin' => $social['social_linkedin'] ?? ''
    ];
}

/**
 * Get site info (name, tagline, logo)
 * @return array
 */
function getSiteInfo() {
    return [
        'name' => getSetting('site_name', 'Govt. ITI Nawada'),
        'tagline' => getSetting('site_tagline', 'Industrial Training Institute'),
        'logo' => getSetting('site_logo', ''),
        'favicon' => getSetting('site_favicon', ''),
        'meta_description' => getSetting('meta_description', ''),
        'meta_keywords' => getSetting('meta_keywords', '')
    ];
}

/**
 * Get recent notices for homepage
 * @param int $limit
 * @return array
 */
function getRecentNotices($limit = 10) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM notices
            WHERE is_active = 1 AND show_on_homepage = 1
            ORDER BY publish_date DESC, created_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Ensure `show_as_popup` column exists in the notices table.
 * This is useful for older databases where the column was not yet added.
 */
function ensureHomepagePopupColumnExists() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SHOW COLUMNS FROM notices LIKE 'show_as_popup'");
        $stmt->execute();
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE notices ADD COLUMN show_as_popup TINYINT(1) DEFAULT 0");
        }
    } catch (Exception $e) {
        // Ignore errors (e.g., permissions or unsupported syntax) to keep existing functionality working.
    }
}

/**
 * Get latest notice to show as popup on homepage
 * @return array|null
 */
function getHomepagePopupNotice() {
    ensureHomepagePopupColumnExists();
    try {
        $pdo = getDBConnection();

        $stmt = $pdo->prepare(
            "SELECT * FROM notices
            WHERE is_active = 1 AND show_as_popup = 1 AND publish_date <= CURDATE()
            ORDER BY publish_date DESC, created_at DESC
            LIMIT 1"
        );
        $stmt->execute();
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Validate CSRF and redirect if invalid
 */
function validateCSRF() {
    if (!verifyCSRFToken(post('csrf_token'))) {
        setFlash('error', 'Invalid request. Please try again.');
        redirect($_SERVER['HTTP_REFERER'] ?? '/admin/index.php');
    }
}
