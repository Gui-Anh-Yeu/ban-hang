<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Lấy danh sách đơn hàng kèm thông tin user
$result = $connect->query("
    SELECT o.id, o.total_price, o.status, o.created_at, u.fullname, u.username 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đơn hàng</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<header class="header">
    <div class="logo"><h2>ĐƠN HÀNG</h2></div>
    <div class="header-right">
        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm">⬅ Quay lại</a>
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<div class="container mt-4">
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Mã ĐH</th>
            <th>Khách hàng</th>
            <th>Tài khoản</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Thời gian</th>
            <th>Cập nhật</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo number_format($row['total_price'], 0, ',', '.'); ?>đ</td>
            <td>
                <span class="badge bg-<?php 
                    echo $row['status']=="pending" ? "warning" : 
                         ($row['status']=="shipping" ? "info" : "success");
                ?>">
                    <?php echo strtoupper($row['status']); ?>
                </span>
            </td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <a href="update_order.php?id=<?php echo $row['id']; ?>&status=shipping" class="btn btn-info btn-sm">🚚 Giao hàng</a>
                <a href="update_order.php?id=<?php echo $row['id']; ?>&status=done" class="btn btn-success btn-sm">✔ Hoàn thành</a>
            </td>
        </tr>
    <?php endwhile; ?>
    
    </tbody>
</table>
</div>
<?php include "bottom_nav.php"; ?>

</body>
</html>
