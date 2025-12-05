<?php
session_start();
include "db.php";

// Chỉ admin mới được vào
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$error = '';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = '';

    // Upload ảnh
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
    }

    // Lưu vào DB
    $stmt = $connect->prepare("INSERT INTO products(name, category, price, description, image) VALUES (?,?,?,?,?)");

    if (!$stmt) {
        die("Lỗi SQL: " . $connect->error);
    }

    $stmt->bind_param("ssdss", $name, $category, $price, $description, $image);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?add_success=1");
        exit;
    } else {
        $error = "Lỗi khi thêm sản phẩm: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- ⭐ HEADER GIỐNG products.php ⭐ -->
<header class="header">
    <div class="logo"><h2>THÊM SẢN PHẨM</h2></div>
    <div class="header-right">
        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm">⬅ Quay lại</a>
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<div class="container mt-4">
    <h3 class="mb-4">Thêm sản phẩm mới</h3>

    <?php if ($error != ''): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <!-- Tên sản phẩm -->
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <!-- Danh mục -->
        <div class="mb-3">
            <label class="form-label">Danh mục</label>
            <select name="category" class="form-control" required>
                <option value="iphone">iPhone</option>
                <option value="samsung">Samsung</option>
                <option value="xiaomi">Xiaomi</option>
                <option value="oppo">OPPO</option>
                <option value="vivo">Vivo</option>
                <option value="realme">Realme</option>
            </select>
        </div>

        <!-- Giá -->
        <div class="mb-3">
            <label class="form-label">Giá</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <!-- Mô tả -->
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <!-- Ảnh -->
        <div class="mb-3">
            <label class="form-label">Ảnh sản phẩm</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" name="submit" class="btn btn-success">Thêm sản phẩm</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include "bottom_nav.php"; ?>

</body>
</html>
