<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    echo json_encode(['status'=>'error','msg'=>'Bạn cần đăng nhập']);
    exit;
}

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action = $_POST['action'] ?? '';
$id = intval($_POST['id'] ?? 0);

if($action=='add' && $id>0){
    if(isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]++;
    else $_SESSION['cart'][$id] = 1;
    echo json_encode(['status'=>'success','msg'=>'Đã thêm vào giỏ','count'=>array_sum($_SESSION['cart'])]);
    exit;
}

if($action=='remove' && $id>0){
    unset($_SESSION['cart'][$id]);
    echo json_encode(['status'=>'success','msg'=>'Đã xóa','count'=>array_sum($_SESSION['cart'])]);
    exit;
}

echo json_encode(['status'=>'error','msg'=>'Hành động không hợp lệ']);
