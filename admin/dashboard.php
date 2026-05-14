<?php
// Only admins (views/admin/dashboard.php will handle session_start)
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || ($_SESSION["user_type"] ?? '') !== 'admin') {
    header("location: ../index.php");
    exit;
}

// Render existing dashboard implementation
require_once __DIR__ . '/../views/admin/dashboard.php';


