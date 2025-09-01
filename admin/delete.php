<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>
<?php
include("../config.php");
$id = $_GET['id'];
$conn->query("DELETE FROM products WHERE id=$id");
header("Location: index.php");
?>
