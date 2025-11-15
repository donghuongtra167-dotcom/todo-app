<?php include "config.php"; ?>
<?php include "header.php"; ?>

<?php
$msg = "";
if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    $u = $stmt->fetch();

    if ($u && password_verify($password, $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        header("Location: index.php");
        exit();
    } else {
        $msg = "<div class='alert alert-danger'>Sai tài khoản hoặc mật khẩu!</div>";
    }
}
?>

<body class="auth-page"> 
    
    <div class="auth-outer-frame">
        <div class="auth-container">
            
            <h3 class="mb-3">Đăng nhập</h3>
            <?= $msg ?>

            <form method="POST">
                <input name="username" class="form-control auth-input-simple mb-3" placeholder="Username" required>
                <input name="password" class="form-control auth-input-simple mb-4" type="password" placeholder="Password" required>
                
                <button class="btn btn-auth-primary">Đăng nhập</button>
            </form>

            <div class="register-text">
                <p class="text-muted mb-0">Chưa có tài khoản? 
                    <a href="register.php" class="fw-bold">Đăng ký ngay</a>
                </p>
            </div>
            
        </div>
    </div>
</body>

<?php include "footer.php"; ?>