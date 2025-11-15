<?php 
include "config.php"; 
include "auth.php"; 
?>
<?php include "header.php"; ?>

<h3>Danh sách công việc</h3>

<div class="d-flex justify-content-between mb-3">
    <a href="add_task.php" class="btn btn-primary">+ Thêm công việc</a>
    <a href="logout.php" class="btn btn-danger">Đăng xuất</a>
</div>

<?php
$status = $_GET['status'] ?? "";
$order = $_GET['order'] ?? "ASC";
$keyword = $_GET['keyword'] ?? ""; 

$sql = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$_SESSION['user_id']];
if ($status !== "") {
    $sql .= " AND status = ?";
    $params[] = $status;
}
if ($keyword !== "") {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $search_term = "%" . $keyword . "%"; 
    $params[] = $search_term;
    $params[] = $search_term;
}

$sql .= " ORDER BY due_date $order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>

<div class="card p-3 shadow-sm mb-3">
    <form method="GET" class="row g-3">
        
        <div class="col-12 mb-3">
            <div class="input-group input-group-lg">
                <input type="text" name="keyword" class="form-control" 
                       placeholder="Nhập tiêu đề hoặc mô tả để tìm kiếm..."
                       value="<?= htmlspecialchars($keyword) ?>">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i> Tìm
                </button>
            </div>
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="" <?= ($status=='') ? 'selected':'' ?>>-- Lọc trạng thái --</option>
                <option value="pending" <?= ($status=='pending') ? 'selected':'' ?>>Chờ</option>
                <option value="in_progress" <?= ($status=='in_progress') ? 'selected':'' ?>>Đang thực hiện</option>
                <option value="completed" <?= ($status=='completed') ? 'selected':'' ?>>Hoàn thành</option>
            </select>
        </div>

        <div class="col-md-4">
            <select name="order" class="form-select">
                <option value="ASC" <?= ($order=='ASC') ? 'selected':'' ?>>Ngày hết hạn: Tăng dần</option>
                <option value="DESC" <?= ($order=='DESC') ? 'selected':'' ?>>Ngày hết hạn: Giảm dần</option>
            </select>
        </div>

        <div class="col-md-4">
            <button class="btn btn-dark w-100">Áp dụng Lọc</button>
        </div>
    </form>
</div>

<table class="table table-bordered table-striped shadow-sm">
    <tr class="table-dark">
        <th>Tiêu đề</th>
        <th>Mô tả</th>
        <th>Hạn</th>
        <th>Trạng thái</th>
        <th width="150">Hành động</th>
    </tr>

    <?php foreach ($tasks as $t): ?>
    <tr>
        <td><?= htmlspecialchars($t['title']) ?></td>
        <td><?= htmlspecialchars($t['description']) ?></td>
        <td><?= htmlspecialchars($t['due_date']) ?></td>
        <td><?= htmlspecialchars($t['status']) ?></td>
        <td>
            <a href="edit_task.php?id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
            <a onclick="return confirm('Xoá công việc?')" href="delete_task.php?id=<?= $t['id'] ?>" class="btn btn-danger btn-sm">Xóa</a>
        </td>
    </tr>
    <?php endforeach; ?>
    
    <?php if (empty($tasks)): ?>
    <tr>
        <td colspan="5" class="text-center">Không tìm thấy công việc nào.</td>
    </tr>
    <?php endif; ?>
    
</table>

<?php include "footer.php"; ?>