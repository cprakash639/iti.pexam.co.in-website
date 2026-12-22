<?php
/**
 * Delete Gallery Category
 * ITI Nawada Admin Panel
 */

require_once __DIR__ . '/../../includes/admin-header.php';
require_once __DIR__ . '/../../../config/database.php';

requireDeletePermission('categories');

if (!isPost()) {
    redirect('/admin/gallery/categories/index.php');
}

validateCSRF();

$id = post('id');
if (!$id) {
    setFlash('error', 'Category ID is required.');
    redirect('/admin/gallery/categories/index.php');
}

$pdo = getDBConnection();

// Get category for logging
$stmt = $pdo->prepare("SELECT name FROM gallery_categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    setFlash('error', 'Category not found.');
    redirect('/admin/gallery/categories/index.php');
}

// Delete category (images will be cascade deleted due to foreign key)
$stmt = $pdo->prepare("DELETE FROM gallery_categories WHERE id = ?");
$stmt->execute([$id]);

logActivity('delete', 'gallery_categories', $id, $category['name']);

setFlash('success', 'Category and all its images deleted successfully.');
redirect('/admin/gallery/categories/index.php');
