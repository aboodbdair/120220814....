<?php
session_start();

if (!isset($_SESSION['role'])) {
    die("Access denied. Please log in.");
}

$type = isset($_GET['type']) ? $_GET['type'] : 'user';

if ($type === 'admin' && $_SESSION['role'] !== 'admin') {
    die("Unauthorized access. Admins only.");
}

if ($type === 'admin') {
    echo "عرض تقرير المدير (Admin Report)";
} else {
    echo "عرض تقرير المستخدم (User Report)";
}
?>