<?php
/**
 * Admin Logout Handler
 * ITI Nawada Admin Panel
 */

require_once __DIR__ . '/includes/auth.php';

logout();
setFlash('success', 'You have been logged out successfully.');
redirect('/admin/login.php');
