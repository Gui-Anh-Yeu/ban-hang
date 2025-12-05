<?php
session_start();
include "db.php";

// Kiểm tra user login
if(!isset($_SESSION['user'])){
    header("Location: user_login.php");
    exit;
}

$userLoggedIn = $_SESSION['user'];

// Xử lý thêm/xóa sản phẩm từ URL (demo)
if(isset($_GET['action'], $_GET['id'])){
    $id = intval($_GET['id']);
    if($_GET['action'] === 'add'){
        // Lấy sản phẩm từ DB
        $stmt = $connect->prepare("SELECT * FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res->num_rows > 0){
            $product = $res->fetch_assoc();
            if(isset($_SESSION['cart'][$id])){
                $_SESSION['cart'][$id]['quantity'] += 1;
            } else {
                $_SESSION['cart'][$id] = [
                    'name' => $product['name'],
                    'price'=> $product['price'],
                    'image'=> $product['image'],
                    'quantity'=> 1
                ];
            }
        }
    } elseif($_GET['action'] === 'remove' && isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit;
}

// Lấy giỏ hàng
$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="logo"><h2>LOGO</h2></div>
    <div class="header-right">
        Xin chào, <strong><?php echo htmlspecialchars($userLoggedIn['fullname']); ?></strong> |
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<section class="cart-frame" style="margin:20px;">
    <h2>Giỏ hàng của bạn</h2>
    <?php if(empty($cart)): ?>
        <p>Giỏ hàng trống!</p>
    <?php else: ?>
    <table class="cart-table" border="1" cellspacing="0" cellpadding="10">
        <thead>
            <tr>
                <th>Ảnh</th>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Xóa</th>
            </tr>
        </thead>
        <tbody id="cart-body">
            <?php foreach($cart as $id => $item): ?>
                <tr data-id="<?php echo $id; ?>">
                    <td>
                        <?php if(!empty($item['image']) && file_exists('uploads/'.$item['image'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" width="80">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td class="price"><?php echo $item['price']; ?></td>
                    <td><input type="number" class="quantity" value="<?php echo $item['quantity']; ?>" min="1"></td>
                    <td class="subtotal"><?php echo $item['price'] * $item['quantity']; ?></td>
                    <td><button class="remove-btn">Xóa</button></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="cart-total" style="margin-top:15px; font-size:18px;">
        Tổng tiền: <span id="total-amount">0</span> đ
    </div>
    <button id="checkout-btn" style="margin-top:15px; padding:10px 20px;">Thanh toán</button>
    <?php endif; ?>
</section>
    <div class="bottom-nav">
        <a href="index.php" class="active">Trang chủ</a>
        <a href="order_history.php">Đơn mua</a>
        <a href="cart.php">
            <div class="cart-icon">&#128722;</div>
        </a>    
    </div>
<script src="cart.js"></script>
</body>
</html>
