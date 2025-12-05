<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Xử lý chọn kiểu lọc
$type = $_GET['type'] ?? 'day'; // day | month | year
$view = $_GET['view'] ?? 'revenue'; // revenue | product

// ================================
// TRUY VẤN DOANH THU
// ================================
function getRevenue($connect, $type) {
    if ($type == 'day') {
        return $connect->query("
            SELECT DATE(created_at) AS time, SUM(total_price) AS total
            FROM orders
            WHERE status='done'
            GROUP BY DATE(created_at)
            ORDER BY time DESC
        ");
    }
    if ($type == 'month') {
        return $connect->query("
            SELECT DATE_FORMAT(created_at,'%Y-%m') AS time, SUM(total_price) AS total
            FROM orders
            WHERE status='done'
            GROUP BY DATE_FORMAT(created_at,'%Y-%m')
            ORDER BY time DESC
        ");
    }
    return $connect->query("
        SELECT YEAR(created_at) AS time, SUM(total_price) AS total
        FROM orders
        WHERE status='done'
        GROUP BY YEAR(created_at)
        ORDER BY time DESC
    ");
}

// ================================
// TRUY VẤN SẢN PHẨM BÁN ĐƯỢC
// ================================
function getProducts($connect, $type) {
    if ($type == 'day') {
        $format = "DATE(o.created_at)";
    } elseif ($type == 'month') {
        $format = "DATE_FORMAT(o.created_at,'%Y-%m')";
    } else {
        $format = "YEAR(o.created_at)";
    }

    return $connect->query("
        SELECT 
            $format AS time,
            p.name,
            SUM(oi.quantity) AS qty,
            SUM(oi.quantity * oi.price) AS money
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        JOIN products p ON oi.product_id = p.id
        WHERE o.status='done'
        GROUP BY time, p.id
        ORDER BY time DESC, qty DESC
    ");
}

$revenueData = getRevenue($connect, $type);
$productData = getProducts($connect, $type);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thống kê doanh thu</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<header class="header">
    <div class="logo"><h2>THỐNG KÊ</h2></div>
    <div class="header-right">
        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm">⬅ Quay lại</a>
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<div class="container mt-3">

<!-- Select group -->
<form method="get" class="row g-2 mb-4">
    <div class="col-md-4">
        <label class="form-label fw-bold">Chọn kiểu thống kê</label>
        <select name="view" class="form-select">
            <option value="revenue" <?= $view=='revenue'?'selected':'' ?>>Doanh thu</option>
            <option value="product" <?= $view=='product'?'selected':'' ?>>Sản phẩm bán được</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold">Theo</label>
        <select name="type" class="form-select">
            <option value="day" <?= $type=='day'?'selected':'' ?>>Ngày</option>
            <option value="month" <?= $type=='month'?'selected':'' ?>>Tháng</option>
            <option value="year" <?= $type=='year'?'selected':'' ?>>Năm</option>
        </select>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-primary w-100">Xem thống kê</button>
    </div>
</form>

<!-- ==============================
         BẢNG DOANH THU
     ============================== -->
<?php if ($view == 'revenue'): ?>
<h3 class="mb-3">💰 Doanh thu theo <?= ($type=='day'?'ngày':($type=='month'?'tháng':'năm')) ?></h3>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Thời gian</th>
            <th>Doanh thu</th>
        </tr>
    </thead>
    <tbody>
        <?php while($r = $revenueData->fetch_assoc()): ?>
        <tr>
            <td><?= $r['time'] ?></td>
            <td><?= number_format($r['total'],0,',','.') ?> đ</td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php endif; ?>

<!-- ==============================
         BẢNG SẢN PHẨM
     ============================== -->
<?php if ($view == 'product'): ?>
<h3 class="mb-3">📦 Sản phẩm bán ra theo <?= ($type=='day'?'ngày':($type=='month'?'tháng':'năm')) ?></h3>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Thời gian</th>
            <th>Sản phẩm</th>
            <th>Số lượng bán</th>
            <th>Doanh thu</th>
        </tr>
    </thead>
    <tbody>
        <?php while($p = $productData->fetch_assoc()): ?>
        <tr>
            <td><?= $p['time'] ?></td>
            <td><?= $p['name'] ?></td>
            <td><?= $p['qty'] ?></td>
            <td><?= number_format($p['money'],0,',','.') ?> đ</td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php endif; ?>

</div>

<?php include "bottom_nav.php"; ?>

</body>
</html>
