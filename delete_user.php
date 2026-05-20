<?php
include "db.php";

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

$id = $_POST['id'] ?? '';

if ($id !== '' && $id !== ($_SESSION['user_id'] ?? '')) {
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
}

header("Location: admin_users.php");
exit();
?>
