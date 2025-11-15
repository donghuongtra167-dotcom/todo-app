<?php include "config.php"; include "auth.php"; ?>
<?php include "header.php"; ?>

<h3>Thêm công việc</h3>

<form method="POST" class="card p-3 shadow-sm">
    <input name="title" class="form-control mb-2" placeholder="Tiêu đề" required>
    <textarea name="description" class="form-control mb-2" placeholder="Mô tả"></textarea>
    <input type="date" name="due_date" class="form-control mb-3">
    
    <div class="d-flex justify-content-end gap-2">
        <a href="index.php" class="btn btn-secondary px-4">Hủy</a>
        <button class="btn btn-primary px-4">Lưu</button>
    </div>
    </form>

<?php
if ($_POST) {
    $pdo->prepare("INSERT INTO tasks(user_id,title,description,due_date) VALUES(?,?,?,?)")
        ->execute([$_SESSION['user_id'], $_POST['title'], $_POST['description'], $_POST['due_date']]);
    header("Location: index.php");
    exit(); 
}
?>

<?php include "footer.php"; ?>