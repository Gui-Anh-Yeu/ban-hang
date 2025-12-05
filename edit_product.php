<?php
session_start();
include "db.php";

// Chỉ admin mới được vào
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Thiếu ID sản phẩm");
}

$id = intval($_GET['id']);

// Lấy dữ liệu sản phẩm theo ID
$stmt = $connect->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Không tìm thấy sản phẩm");
}

// Lấy danh mục duy nhất
$catResult = $connect->query("SELECT DISTINCT category FROM products");

// Xử lý update
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];

    // Ảnh
    $image = $product['image']; // giữ ảnh cũ
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }

    $stmt = $connect->prepare("UPDATE products 
        SET name=?, price=?, description=?, category=?, image=?, quantity=? 
        WHERE id=?");

    $stmt->bind_param("sdsssii", $name, $price, $description, $category, $image, $quantity, $id);
    $stmt->execute();

    header("Location: products.php?update_success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- ⭐ HEADER GIỐNG products.php ⭐ -->
<header class="header">
    <div class="logo"><h2>SỬA SẢN PHẨM</h2></div>
    <div class="header-right">
        <a href="products.php" class="btn btn-secondary btn-sm">⬅ Quay lại</a>
        <a href="index.php?logout=1" class="logout-btn">Đăng xuất</a>
    </div>
</header>

<div class="container mt-4">

    <h3 class="mb-3">Sửa sản phẩm</h3>

    <form method="post" enctype="multipart/form-data">

        <label class="mt-2">Tên sản phẩm</label>
        <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>

        <label class="mt-2">Giá</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>

        <label class="mt-2">Danh mục</label>
        <select name="category" class="form-control">
            <?php while ($cat = $catResult->fetch_assoc()) { ?>
                <option value="<?= $cat['category'] ?>" <?= ($cat['category'] == $product['category']) ? "selected" : "" ?>>
                    <?= ucfirst($cat['category']) ?>
                </option>
            <?php } ?>
        </select>

        <label class="mt-2">Số lượng</label>
        <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>

        <label class="mt-2">Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= $product['description'] ?></textarea>

        <label class="mt-3">Ảnh hiện tại</label><br>
        <img src="uploads/<?= $product['image'] ?>" width="120" style="border:1px solid #ddd"><br>

        <label class="mt-2">Chọn ảnh mới (nếu muốn đổi)</label>
        <input type="file" name="image" class="form-control">

        <button class="btn btn-primary mt-3" name="update">Cập nhật</button>
        <a href="products.php" class="btn btn-secondary mt-3">Quay lại</a>

    </form>

</div>

<?php include "bottom_nav.php"; ?>

</body>
</html>
