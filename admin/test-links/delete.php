<?php
/**
 * Test Links Management - Delete
 * ITI Nawada Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';

if (!isPost()) {
    redirect('/admin/test-links/index.php');
}

if (!verifyCSRFToken(post('csrf_token'))) {
    setFlash('error', 'Invalid request. Please try again.');
    redirect('/admin/test-links/index.php');
}

$id = post('id');
if (!$id) {
    setFlash('error', 'Invalid test link ID');
    redirect('/admin/test-links/index.php');
}

$pdo = getDBConnection();

$stmt = $pdo->prepare("SELECT trade_name, year FROM test_links WHERE id = ?");
$stmt->execute([$id]);
$testLink = $stmt->fetch();

if (!$testLink) {
    setFlash('error', 'Test link not found');
    redirect('/admin/test-links/index.php');
}

$stmt = $pdo->prepare("DELETE FROM test_links WHERE id = ?");
$stmt->execute([$id]);

logActivity('delete', 'test_links', $id, $testLink['trade_name'] . ' (' . $testLink['year'] . ' Year)');

setFlash('success', 'Test link deleted successfully!');
redirect('/admin/test-links/index.php');
