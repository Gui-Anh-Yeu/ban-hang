<?php
session_start();
include "db.php";
$error = "";
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $connect->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: index.php");
            exit;
        } else {
            $error = "Sai mật khẩu!";
        }
    } else {
        $error = "Tài khoản không tồn tại!";
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng nhập User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card p-4" style="width:350px;">
    <h3 class="text-center mb-3">Đăng nhập User</h3>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" class="form-control mb-2" placeholder="Tên đăng nhập" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Mật khẩu" required>
        <button class="btn btn-primary w-100" type="submit" name="login">Đăng nhập</button>
    </form>
    <p class="text-center mt-3">Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
    <p class="text-center mt-1">Đăng nhập Admin? <a href="admin_login.php">Tại đây</a></p>
</div>
</body>
</html>
