<?php
session_start();
include "db.php";

// Kiểm tra user/admin login
$userLoggedIn = isset($_SESSION['user']);
$adminLoggedIn = isset($_SESSION['admin']);

// Xử lý logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Lấy sản phẩm từ DB
$result = $connect->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>SHOP BÁN ĐIỆN THOẠI</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<!-- HEADER -->
<header class="header">
    <div class="logo">
        <h2>LOGO</h2>
    </div>
    <div class="search-box">
        <input type="text" id="search-input" placeholder="Tìm kiếm sản phẩm...">
        <button id="search-btn">&#128269;</button>
    </div>
    <div class="header-right">
        <?php if($userLoggedIn): ?>
            Xin chào, <strong><?php echo htmlspecialchars($_SESSION['user']['fullname']); ?></strong> |
            <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
        <?php elseif($adminLoggedIn): ?>
            Xin chào Admin, <strong><?php echo htmlspecialchars($_SESSION['admin']['username']); ?></strong> |
            <a href="admin_dashboard.php">Admin Panel</a> |
            <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
        <?php else: ?>
            <a href="user_login.php" class="login-btn">Đăng nhập User</a>
            <a href="register.php" class="register-btn">Đăng ký</a> |
            <a href="admin_login.php" class="login-btn">Đăng nhập Admin</a>
        <?php endif; ?>
    </div>
</header>

<!-- BANNER -->
<section class="banner">
    <div class="banner-text">
        <h1>Điện thoại Mới Nhất 2025</h1>
        <h2>Giảm giá lên đến 30%!</h2>
    </div>
    <div class="banner-right">
        <h1>iPhone 17 Pro Max</h1>
    </div>
    <img src="Anh/1.jpg" class="banner-img" alt="">
</section>

<!-- PHONE CATEGORIES -->
<section class="phone-categories-frame">
    <div class="phone-categories"> 
        <button class="category-btn" data-category="all">Tất cả</button>
        <button class="category-btn" data-category="iphone">iPhone</button>
        <button class="category-btn" data-category="xiaomi">Xiaomi</button>
        <button class="category-btn" data-category="samsung">Samsung</button>
        <button class="category-btn" data-category="vivo">Vivo</button>
        <button class="category-btn" data-category="oppo">OPPO</button>
        <button class="category-btn" data-category="realme">Realme</button>
    </div>
</section>

<!-- PRODUCTS -->
<section class="products-frame" id="product-list">
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-box" data-category="<?php echo htmlspecialchars($row['category']); ?>">
            <?php if(!empty($row['image']) && file_exists('uploads/'.$row['image'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <?php else: ?>
                <div style="width:100%;height:150px;background:#eee;display:flex;align-items:center;justify-content:center;color:#999">No Image</div>
            <?php endif; ?>
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p><?php echo number_format($row['price'],0,',','.'); ?>đ</p>
            <button onclick="addToCart(<?php echo $row['id']; ?>)">Thêm vào giỏ</button>
        </div>
    <?php endwhile; ?>
</section>

<!-- BOTTOM MENU -->
<div class="bottom-nav">
    <a href="index.php" class="active">Trang chủ</a>
    <a href="order_history.php">Đơn mua</a>
    <a href="cart.php">
        <div class="cart-icon">&#128722;</div>
    </a>    
</div>

<!-- JS -->
<script src="script.js"></script>
<script>
// Thêm sản phẩm vào giỏ
function addToCart(productId) {
    <?php if(!$userLoggedIn): ?>
        alert("Bạn cần đăng nhập để thêm sản phẩm vào giỏ!");
        window.location.href = 'user_login.php';
    <?php else: ?>
        window.location.href = 'cart.php?action=add&id=' + productId;
    <?php endif; ?>
}
</script>
</body>
</html>
