<?php
/**
 * Trade Pages Management - Delete
 * ITI Nawada Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

if (!isPost() || !verifyCSRFToken(post('csrf_token'))) {
    setFlash('error', 'Invalid request');
    redirect('/admin/trade-pages/index.php');
}

$id = post('id');
if (!$id) {
    setFlash('error', 'Invalid trade page ID');
    redirect('/admin/trade-pages/index.php');
}

$pdo = getDBConnection();

// Get trade page info for logging
$stmt = $pdo->prepare("SELECT trade_name FROM trade_pages WHERE id = ?");
$stmt->execute([$id]);
$tradePage = $stmt->fetch();

if (!$tradePage) {
    setFlash('error', 'Trade page not found');
    redirect('/admin/trade-pages/index.php');
}

// Delete trade page (CASCADE will delete year_content and info_boxes)
$stmt = $pdo->prepare("DELETE FROM trade_pages WHERE id = ?");
$stmt->execute([$id]);

logActivity('delete', 'trade_pages', $id, $tradePage['trade_name']);

setFlash('success', 'Trade page deleted successfully!');
redirect('/admin/trade-pages/index.php');
