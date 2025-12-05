<?php
session_start();
include "db.php";

// Kiểm tra admin login
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$admin = $_SESSION['admin'];

// Lấy danh sách sản phẩm (có lọc theo danh mục nếu có GET)
$sql = "SELECT * FROM products ORDER BY created_at DESC";
if (isset($_GET['category']) && $_GET['category'] !== "all") {
    $cat = $_GET['category'];
    $stmt = $connect->prepare("SELECT * FROM products WHERE category=? ORDER BY created_at DESC");
    $stmt->bind_param("s", $cat);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $connect->query($sql);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="logo">
        <h2>ADMIN PANEL</h2>
    </div>

    <div class="search-box">
        <input type="text" id="search-input" placeholder="Tìm kiếm sản phẩm...">
        <button id="search-btn">&#128269;</button>
    </div>

    <div class="header-right">
        Xin chào Admin, 
        <strong><?php echo htmlspecialchars($admin['username']); ?></strong> 
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<!-- BANNER -->
<section class="banner">
    <div class="banner-text">
        <h1>Quản lý cửa hàng</h1>
        <h2>Trang dành cho quản trị viên</h2>
    </div>
    <div class="banner-right">
        <h1>Admin Dashboard</h1>
    </div>
    <img src="Anh/1.jpg" class="banner-img" alt="">
</section>

<!-- DANH MỤC -->
<section class="phone-categories-frame">
    <div class="phone-categories"> 
        <a href="admin_dashboard.php?category=all" class="category-btn">Tất cả</a>
        <a href="admin_dashboard.php?category=iphone" class="category-btn">iPhone</a>
        <a href="admin_dashboard.php?category=xiaomi" class="category-btn">Xiaomi</a>
        <a href="admin_dashboard.php?category=samsung" class="category-btn">Samsung</a>
        <a href="admin_dashboard.php?category=vivo" class="category-btn">Vivo</a>
        <a href="admin_dashboard.php?category=oppo" class="category-btn">OPPO</a>
        <a href="admin_dashboard.php?category=realme" class="category-btn">Realme</a>
    </div>
</section>

<!-- PRODUCTS -->
<section class="products-frame" id="product-list">
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-box" data-category="<?php echo htmlspecialchars($row['category']); ?>">

            <?php if(!empty($row['image']) && file_exists('uploads/'.$row['image'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="">
            <?php else: ?>
                <div style="width:100%;height:150px;background:#eee;display:flex;align-items:center;justify-content:center;color:#999">
                    No Image
                </div>
            <?php endif; ?>

            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</p>

            <!-- KHÔNG có STT và KHÔNG có nút sửa/xóa -->
        </div>
    <?php endwhile; ?>
</section>

<!-- BOTTOM NAV -->
<?php include "bottom_nav.php"; ?>

<script src="script.js"></script>
<script>
    // Tìm kiếm chung 
    function filterProducts() { filterProductsForDashboard(); }
</script>

</body>
</html>
