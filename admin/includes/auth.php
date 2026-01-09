<?php
/**
 * Admin Auth Check
 * Include this at the top of every admin page
 */
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// Get admin info
$adminName = $_SESSION['admin_name'] ?? 'Admin';
$adminUsername = $_SESSION['admin_username'] ?? 'admin';

// Get current page for navigation highlight
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
