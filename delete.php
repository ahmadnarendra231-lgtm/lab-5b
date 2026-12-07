<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

$matric = $_GET['matric'];
$stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();

header("Location: users.php");
exit();
?>