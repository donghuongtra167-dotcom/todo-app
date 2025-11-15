<?php include "config.php"; ?>
<?php include "header.php"; ?>

<?php
$msg = "";
if ($_POST) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password_input = $_POST['password'] ?? ''; 
    $password = password_hash($password_input, PASSWORD_DEFAULT);

    try {
        $pdo->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)")
            ->execute([$username,$email,$password]);
    
        header("Location: login.php"); 
        exit(); 
        
    } catch (PDOException $e) {
        $msg = "<div class='alert alert-danger'>Lỗi: Không thể đăng ký. Tên đăng nhập hoặc Email có thể đã được sử dụng.</div>";
    }
}
?>

<body class="auth-page"> 
    <div class="auth-outer-frame">
        <div class="auth-container">
            
            <h3 class="mb-3">Tạo tài khoản mới</h3>
            <?= $msg ?>

            <form method="POST">
                <input name="username" class="form-control auth-input-simple mb-3" placeholder="Tên đăng nhập" required>
                <input name="email" class="form-control auth-input-simple mb-3" type="email" placeholder="Email">
                <input name="password" class="form-control auth-input-simple mb-4" type="password" placeholder="Mật khẩu" required>
                
                <button class="btn btn-auth-primary">Đăng ký</button>
            </form>

            <div class="register-text">
                <p class="text-muted mb-0">Đã có tài khoản? 
                    <a href="login.php" class="fw-bold">Đăng nhập</a>
                </p>
            </div>
            
        </div>
    </div>
</body>

<?php include "footer.php"; ?>