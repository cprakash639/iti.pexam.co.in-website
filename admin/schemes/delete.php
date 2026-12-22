<?php
/**
 * Delete Scheme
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
        $stmt = $pdo->prepare("DELETE FROM schemes WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Scheme deleted successfully.');
    } catch (Exception $e) {
        setFlash('error', 'Failed to delete scheme. ' . $e->getMessage());
    }
}

redirect('/admin/schemes/index.php');
