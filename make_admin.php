<?php
include "db.php";

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

$id = $_POST['id'] ?? '';
$type = $_POST['type'] ?? 'user';
$type = $type === 'admin' ? 'admin' : 'user';

if ($id !== '') {
    $stmt = $conn->prepare("UPDATE users SET user_type = ? WHERE user_id = ?");
    $stmt->bind_param("ss", $type, $id);
    $stmt->execute();
}

header("Location: admin_users.php");
exit();
?>
