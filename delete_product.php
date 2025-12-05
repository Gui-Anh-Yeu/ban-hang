<?php
include 'db.php';
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$id = $_GET['id'];

// Xóa ảnh cũ trước (nếu có)
$stmt = $connect->prepare("SELECT image FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$img = $stmt->get_result()->fetch_assoc();

if(file_exists("uploads/" . $img['image'])){
    unlink("uploads/" . $img['image']);
}

// Xóa sản phẩm
$stmt = $connect->prepare("DELETE FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: products.php");
<?php include "bottom_nav.php"; ?>

exit;
