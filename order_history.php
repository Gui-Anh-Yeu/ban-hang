<?php
session_start();
include "db.php";

// Kiểm tra user login
if(!isset($_SESSION['user'])){
    header("Location: user_login.php");
    exit;
}

$user = $_SESSION['user'];

// Lấy danh sách đơn hàng
$stmt = $connect->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="logo"><h2>LOGO</h2></div>
    <div class="header-right">
        Xin chào, <strong><?php echo htmlspecialchars($user['fullname']); ?></strong> |
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<section style="margin:20px;">
    <h2>Lịch sử đơn hàng</h2>
    <?php if($orders->num_rows === 0): ?>
        <p>Bạn chưa có đơn hàng nào.</p>
    <?php else: ?>
        <?php while($order = $orders->fetch_assoc()): ?>
            <div style="border:1px solid #ccc; margin-bottom:15px; padding:10px; border-radius:8px;">
                <p>Đơn hàng #<?php echo $order['id']; ?> - Ngày: <?php echo $order['created_at']; ?> - Tổng tiền: <?php echo number_format($order['total'],0,',','.'); ?> đ</p>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                    <?php
                        $stmt2 = $connect->prepare("SELECT * FROM order_items WHERE order_id=?");
                        $stmt2->bind_param("i", $order['id']);
                        $stmt2->execute();
                        $items = $stmt2->get_result();
                        while($item = $items->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'],0,',','.'); ?> đ</td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['price']*$item['quantity'],0,',','.'); ?> đ</td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
    <div class="bottom-nav">
        <a href="index.php" class="active">Trang chủ</a>
        <a href="order_history.php">Đơn mua</a>
        <a href="cart.php">
            <div class="cart-icon">&#128722;</div>
        </a>    
    </div>
</section>
</body>
</html>
