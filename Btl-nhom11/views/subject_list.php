<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/subject_functions.php';

// Kiểm tra đăng nhập
checkLogin(__DIR__ . '/../index.php');

// Lấy danh sách môn học
$subjects = getAllSubjects();
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

$pageTitle = 'Danh sách môn học';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>📚 Danh sách môn học</h3>
    <a href="add_subject.php" class="btn btn-primary">+ Thêm môn học</a>
</div>

<!-- Thông báo trạng thái -->
<?php if ($msg === 'add_success'): ?>
    <div class="alert alert-success">✅ Thêm môn học thành công!</div>
<?php elseif ($msg === 'update_success'): ?>
    <div class="alert alert-success">✏️ Cập nhật môn học thành công!</div>
<?php elseif ($msg === 'delete_success'): ?>
    <div class="alert alert-success">🗑️ Xóa môn học thành công!</div>
<?php elseif ($error): ?>
    <div class="alert alert-danger">⚠️ Lỗi: <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Bảng hiển thị danh sách -->
<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Mã môn học</th>
            <th>Tên môn học</th>
            <th>Số tín chỉ</th>
            <th>Giảng viên</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($subjects)): ?>
            <?php foreach ($subjects as $index => $sub): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($sub['subject_code']) ?></td>
                    <td><?= htmlspecialchars($sub['subject_name']) ?></td>
                    <td><?= htmlspecialchars($sub['credits']) ?></td>
                    <td><?= htmlspecialchars($sub['lecturer']) ?></td>
                    <td>
                        <a href="edit_subject.php?id=<?= $sub['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                        <a href="../handle/subject_process.php?action=delete&id=<?= $sub['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Bạn có chắc muốn xóa môn học này?');">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center text-muted">Chưa có môn học nào.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
