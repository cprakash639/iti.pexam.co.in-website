<?php
/**
 * Delete Trade
 * ITI Nawada Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)get('id');

if ($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("DELETE FROM trades WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Trade deleted successfully.');
    } catch (Exception $e) {
        setFlash('error', 'Failed to delete trade. ' . $e->getMessage());
    }
}

redirect('/admin/trades/index.php');
