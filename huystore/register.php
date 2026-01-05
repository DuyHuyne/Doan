<?php
session_start();
include 'config.php';
$conn = getDBConnection();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    if (empty($username) || empty($password) || empty($password_confirm)) {
        $error = 'Vui lòng nhập đầy đủ thông tin';
    } else if ($password !== $password_confirm) {
        $error = 'Mật khẩu xác nhận không khớp';
    } else {
        // Kiểm tra đã tồn tại
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username đã tồn tại';
        } else {
            $ins = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, "customer")');
            $ins->bind_param('ss', $username, $password);
            if ($ins->execute()) {
                header('Location: login.php?success=1');
                exit;
            } else {
                $error = 'Lỗi tạo tài khoản';
            }
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Đăng ký</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="py-4 px-2">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-6 col-lg-4">
      <div class="col-12 col-sm-10 col-md-6 col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h3 class="card-title text-center mb-4">Đăng ký tài khoản</h3>
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input name="username" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Xác nhận Password</label>
                <input type="password" name="password_confirm" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100">Đăng ký</button>
              <div class="text-center mt-3">
                <span>Đã có tài khoản? <a href="login.php">Đăng nhập</a></span>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
</html>
