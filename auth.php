<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    die("Access denied");
}
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }
}

function requireAdmin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo "❌ Access denied (Admin only)";
        exit();
    }
}

function requireCashier() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'cashier') {
        echo "❌ Access denied (Cashier only)";
        exit();
    }
}
?>