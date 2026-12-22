<?php
/**
 * Admin Users - Delete
 */

require_once __DIR__ . '/../includes/auth.php';
requireRole('super_admin');

if (!isPost() || !verifyCSRFToken(post('csrf_token'))) {
    setFlash('error', 'Invalid request');
    redirect('/admin/users/index.php');
}

$id = post('id');
$result = deleteAdmin($id);

if ($result['success']) {
    setFlash('success', 'Admin user deleted successfully!');
} else {
    setFlash('error', $result['error']);
}

redirect('/admin/users/index.php');
