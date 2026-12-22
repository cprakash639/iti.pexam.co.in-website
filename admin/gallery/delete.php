<?php
/**
 * Gallery Management - Delete Image
 * ITI Nawada Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

// Only accept POST requests
if (!isPost()) {
    redirect('/admin/gallery/index.php');
}

// Verify CSRF token
if (!verifyCSRFToken(post('csrf_token'))) {
    setFlash('error', 'Invalid request. Please try again.');
    redirect('/admin/gallery/index.php');
}

$id = post('id');
if (!$id) {
    setFlash('error', 'Invalid image ID');
    redirect('/admin/gallery/index.php');
}

$pdo = getDBConnection();

// Get image info before deletion
$stmt = $pdo->prepare("SELECT image_path FROM gallery_images WHERE id = ?");
$stmt->execute([$id]);
$image = $stmt->fetch();

if (!$image) {
    setFlash('error', 'Image not found');
    redirect('/admin/gallery/index.php');
}

// Delete from database
$deleteStmt = $pdo->prepare("DELETE FROM gallery_images WHERE id = ?");
$deleteStmt->execute([$id]);

// Delete file from server
if ($image['image_path']) {
    deleteFile($image['image_path']);
}

setFlash('success', 'Image deleted successfully!');
redirect('/admin/gallery/index.php');
