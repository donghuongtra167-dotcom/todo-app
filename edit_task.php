<?php
include "config.php";
include "auth.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) {
    die("Không tìm thấy công việc hoặc bạn không có quyền sửa!");
}

if ($_POST) {
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $date  = $_POST['due_date'];
    $status = $_POST['status'];

    $sql = "UPDATE tasks SET title=?, description=?, due_date=?, status=?
            WHERE id=? AND user_id=?";
    $stmt2 = $pdo->prepare($sql);

    $stmt2->execute([$title, $desc, $date, $status, $id, $_SESSION['user_id']]);

    header("Location: index.php");
    exit();
}
?>

<?php include "header.php"; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <h2 class="mb-4 text-center text-primary">📝 Chỉnh Sửa Công Việc</h2>
            
            <form method="POST" class="card shadow-lg p-4 p-md-5 border-0 rounded-3">

                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Tiêu đề</label>
                    <input name="title" id="title" class="form-control form-control-lg" 
                           value="<?= htmlspecialchars($task['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Mô tả</label>
                    <textarea name="description" id="description" class="form-control" rows="4"><?= htmlspecialchars($task['description']) ?></textarea>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="due_date" class="form-label fw-bold">Ngày hết hạn</label>
                        <input type="date" name="due_date" id="due_date" class="form-control" 
                               value="<?= $task['due_date'] ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-bold">Trạng thái</label>
                        <select name="status" id="status" class="form-select">
                            <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Đang Chờ (Pending)</option>
                            <option value="in_progress" <?= $task['status']=='in_progress'?'selected':'' ?>>Đang Thực Hiện (In Progress)</option>
                            <option value="completed" <?= $task['status']=='completed'?'selected':'' ?>>Hoàn Thành (Completed)</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="index.php" class="btn btn-outline-secondary px-4">Hủy</a> 
                    <button class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-save me-2"></i> Cập nhật công việc
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>