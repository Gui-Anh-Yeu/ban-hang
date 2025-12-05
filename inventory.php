<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$admin = $_SESSION['admin'];

// Lấy tồn kho sản phẩm
$result = $connect->query("SELECT id, name, price, category, quantity, image FROM products ORDER BY quantity ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tồn kho sản phẩm</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<header class="header">
    <div class="logo"><h2>TỒN KHO</h2></div>

    <div class="header-right">
        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm">⬅ Quay lại</a>
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<section class="banner">
    <div class="banner-text">
        <h1>Tồn kho sản phẩm</h1>
        <h2>Quản lý số lượng</h2>
    </div>
    <img src="Anh/1.jpg" class="banner-img" alt="">
</section>

<div class="container mt-4">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Ảnh</th>
                <th>Tên SP</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Số lượng tồn</th>
                <th>Cập nhật</th>
            </tr>
        </thead>

        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php if(!empty($row['image']) && file_exists('uploads/'.$row['image'])): ?>
                        <img src="uploads/<?php echo $row['image']; ?>" width="60">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>

                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td><?php echo number_format($row['price']); ?>đ</td>

                <td>
                    <strong 
                        style="color:<?php 
                            if($row['quantity'] == 0) echo 'red';
                            else if($row['quantity'] < 5) echo 'orange';
                            else echo 'green';
                        ?>">
                        <?php echo $row['quantity']; ?>
                    </strong>
                </td>

                <td>
                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">✏ Sửa</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "bottom_nav.php"; ?>

</body>
</html>
