<?php
require_once("functions.php");
require_once("db.php");
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

$id = intval($_POST['id'] ?? 0);
$csrf_token = $_POST['csrf_token'] ?? '';

if ($id <= 0 || !validate_csrf_token($csrf_token)) {
    redirect('dashboard.php');
}

$stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

redirect('dashboard.php');
?>