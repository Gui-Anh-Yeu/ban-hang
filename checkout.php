<?php
session_start();
include "db.php";

// Kiểm tra user login
if(!isset($_SESSION['user'])){
    header("Location: user_login.php");
    exit;
}

$user = $_SESSION['user'];
$cart = $_SESSION['cart'] ?? [];

if(empty($cart)){
    header("Location: cart.php");
    exit;
}

// Xử lý đặt hàng
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Tính tổng
    $total = 0;
    foreach($cart as $item){
        $total += $item['price'] * $item['quantity'];
    }

    // Thêm vào bảng orders
    $stmt = $connect->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
    $stmt->bind_param("id", $user['id'], $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Thêm chi tiết đơn hàng
    $stmt2 = $connect->prepare("INSERT INTO order_items (order_id, product_id, name, price, quantity) VALUES (?, ?, ?, ?, ?)");
    foreach($cart as $id => $item){
        $stmt2->bind_param("iisdi", $order_id, $id, $item['name'], $item['price'], $item['quantity']);
        $stmt2->execute();
    }

    // Xóa giỏ hàng
    unset($_SESSION['cart']);

    $success = true;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="logo"><h2>LOGO</h2></div>
    <div class="header-right">
        Xin chào, <strong><?php echo htmlspecialchars($user['fullname']); ?></strong> |
        <a href="index.php">Trang chủ</a> |
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<section style="margin:20px;">
    <h2>Thanh toán</h2>
    <?php if(isset($success) && $success): ?>
        <p>Đặt hàng thành công! Cảm ơn bạn đã mua hàng.</p>
        <a href="order_history.php">Xem lịch sử đơn hàng</a>
        <a href="index.php">Tiếp tục mua sắm</a>
    <?php else: ?>
        <p>Tổng tiền cần thanh toán: 
            <?php 
                $total = 0;
                foreach($cart as $item){
                    $total += $item['price'] * $item['quantity'];
                }
                echo number_format($total,0,',','.').' đ';
            ?>
        </p>
        <form method="post">
            <button type="submit" style="padding:10px 20px;">Xác nhận thanh toán</button>
        </form>
    <?php endif; ?>
</section>
</body>
</html>
