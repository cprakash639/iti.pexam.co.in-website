<?php
/**
 * Notice Management - Delete Notice
 * ITI Nawada Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

// Only accept POST requests
if (!isPost()) {
    redirect('/admin/notices/index.php');
}

// Verify CSRF token
if (!verifyCSRFToken(post('csrf_token'))) {
    setFlash('error', 'Invalid request. Please try again.');
    redirect('/admin/notices/index.php');
}

$id = post('id');
if (!$id) {
    setFlash('error', 'Invalid notice ID');
    redirect('/admin/notices/index.php');
}

$pdo = getDBConnection();

// Get notice info before deletion
$stmt = $pdo->prepare("SELECT attachment_path FROM notices WHERE id = ?");
$stmt->execute([$id]);
$notice = $stmt->fetch();

if (!$notice) {
    setFlash('error', 'Notice not found');
    redirect('/admin/notices/index.php');
}

// Delete from database
$deleteStmt = $pdo->prepare("DELETE FROM notices WHERE id = ?");
$deleteStmt->execute([$id]);

// Delete attachment file if exists
if ($notice['attachment_path']) {
    deleteFile($notice['attachment_path']);
}

setFlash('success', 'Notice deleted successfully!');
redirect('/admin/notices/index.php');
