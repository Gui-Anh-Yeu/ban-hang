<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Danh mục cố định
$allCategories = ['iphone','samsung','xiaomi','oppo','vivo','realme'];

// Lấy sản phẩm theo lọc
$sqlAll = "SELECT * FROM products ORDER BY created_at DESC";

if (isset($_GET['category']) && $_GET['category'] !== "all") {
    $cat = $_GET['category'];
    $stmt = $connect->prepare("SELECT * FROM products WHERE category = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $cat);
    $stmt->execute();
    $products = $stmt->get_result();
    $stmt->close();
} else {
    $products = $connect->query($sqlAll);
}

// 🔥 TÍNH TỔNG SỐ LƯỢNG
$totalQty = 0;

if (isset($_GET['category']) && $_GET['category'] !== "all") {
    $cat = $_GET['category'];
    $stmt2 = $connect->prepare("SELECT SUM(quantity) AS total_qty FROM products WHERE category = ?");
    $stmt2->bind_param("s", $cat);
    $stmt2->execute();
    $totalQty = $stmt2->get_result()->fetch_assoc()['total_qty'] ?? 0;
    $stmt2->close();
} else {
    $totalQty = $connect->query("SELECT SUM(quantity) AS total_qty FROM products")->fetch_assoc()['total_qty'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="logo"><h2>DANH SÁCH SẢN PHẨM</h2></div>
    <div class="header-right">
        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm">⬅ Quay lại</a>
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<div class="container mt-4">

    <!-- ⭐ FORM LỌC + NÚT THÊM SẢN PHẨM (bên phải) -->
    <form method="get" class="mb-3 d-flex align-items-end justify-content-between">

        <!-- BÊN TRÁI -->
        <div class="d-flex align-items-end gap-3">

            <div>
                <label class="form-label">Danh mục</label>
                <select name="category" class="form-select" style="width:220px;">
                    <option value="all">Tất cả danh mục</option>
                    <?php foreach ($allCategories as $catOpt): ?>
                        <?php $catVal = htmlspecialchars($catOpt); ?>
                        <option value="<?= $catVal ?>"
                            <?= (isset($_GET['category']) && $_GET['category'] === $catOpt) ? "selected" : "" ?>>
                            <?= ucfirst($catVal) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn btn-primary">Lọc</button>

            <?php if (isset($_GET['category']) && $_GET['category'] !== "all"): ?>
                <a href="products.php" class="btn btn-outline-secondary">Xóa lọc</a>
            <?php endif; ?>

        </div>

        <!-- BÊN PHẢI -->
        <a href="add_product.php" class="btn btn-success">+ Thêm sản phẩm</a>

    </form>

    <!-- ⭐ TỔNG SỐ LƯỢNG -->
    <div class="alert alert-info fs-5">
        <strong>Tổng số lượng sản phẩm:</strong> <?= number_format($totalQty) ?>
    </div>

    <!-- ⭐ BẢNG SẢN PHẨM -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>STT</th>
                <th>Ảnh</th>
                <th>Tên</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Ngày</th>
                <th>Hành động</th>
            </tr>
        </thead>

        <tbody>
        <?php $stt = 1; ?>
        <?php if ($products && $products->num_rows > 0): ?>
            <?php while ($row = $products->fetch_assoc()): ?>
                <tr>
                    <td><?= $stt++ ?></td>

                    <td>
                        <?php $imgPath = "uploads/" . $row['image']; ?>
                        <?php if (!empty($row['image']) && file_exists($imgPath)): ?>
                            <img src="<?= $imgPath ?>" width="70" alt="product">
                        <?php else: ?>
                            <span class="text-muted">No Image</span>
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td><?= number_format($row['price'], 0, ',', '.') ?>đ</td>
                    <td><?= (int)$row['quantity'] ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>

                    <td>
                        <a href="edit_product.php?id=<?= (int)$row['id'] ?>" class="btn btn-primary btn-sm">Sửa</a>
                        <a onclick="return confirm('Xóa sản phẩm?')" href="delete_product.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" class="text-center text-muted">Không có sản phẩm nào.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "bottom_nav.php"; ?>
</body>
</html>
