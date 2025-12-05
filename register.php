<?php
session_start();
include "db.php";
$error = "";
if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    if ($password !== $confirm) {
        $error = "Mật khẩu không khớp!";
    } else {
        $stmt = $connect->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Tên đăng nhập đã tồn tại!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $connect->prepare("INSERT INTO users(fullname, username, password) VALUES(?,?,?)");
            $stmt->bind_param("sss", $fullname, $username, $hash);
            $stmt->execute();
            $_SESSION['user'] = [
                'fullname' => $fullname,
                'username' => $username
            ];
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng ký User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card p-4" style="width:350px;">
    <h3 class="text-center mb-3">Đăng ký User</h3>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="fullname" class="form-control mb-2" placeholder="Họ tên" required>
        <input type="text" name="username" class="form-control mb-2" placeholder="Tên đăng nhập" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Mật khẩu" required>
        <input type="password" name="confirm" class="form-control mb-3" placeholder="Xác nhận mật khẩu" required>
        <button class="btn btn-success w-100" type="submit" name="register">Đăng ký</button>
    </form>
    <p class="text-center mt-3">Đã có tài khoản? <a href="user_login.php">Đăng nhập</a></p>
</div>
</body>
</html>
