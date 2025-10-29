<?php
require_once __DIR__ . '/../functions/auth.php';
checkLogin(__DIR__ . '/../index.php');
require_once __DIR__ . '/../functions/study_plan_functions.php';

$currentUser = getCurrentUser();
$plans = getAllStudyPlans();
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

$pageTitle = 'Danh sách kế hoạch học tập';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>DANH SÁCH KẾ HOẠCH HỌC TẬP</h3>
    <a class="btn btn-primary" href="study_plan/add_study_plan.php">Create</a>
</div>

<?php if ($msg === 'add_success'): ?>
    <div class="alert alert-success">Thêm kế hoạch thành công.</div>
<?php elseif ($msg === 'update_success'): ?>
    <div class="alert alert-success">Cập nhật thành công.</div>
<?php elseif ($msg === 'delete_success'): ?>
    <div class="alert alert-success">Xóa thành công.</div>
<?php elseif ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="table-responsive">
<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tiêu đề</th>
            <th>Mô tả</th>
            <th>Ngày bắt đầu</th>
            <th>Ngày kết thúc</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
    <?php if (count($plans) === 0): ?>
        <tr><td colspan="7" class="text-center">Chưa có kế hoạch nào.</td></tr>
    <?php else: ?>
        <?php foreach ($plans as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['id']) ?></td>
                <td><?= htmlspecialchars($p['title']) ?></td>
                <td style="max-width:300px;white-space:pre-wrap;"><?= nl2br(htmlspecialchars($p['description'])) ?></td>
                <td><?= htmlspecialchars($p['start_date']) ?></td>
                <td><?= htmlspecialchars($p['end_date']) ?></td>
                <td><?= htmlspecialchars($p['status']) ?></td>
                <td style="width:160px;">
                    <a class="btn btn-sm btn-warning" href="study_plan/edit_study_plan.php?id=<?= $p['id'] ?>">Sửa</a>
                    <a class="btn btn-sm btn-danger"
                       href="../handle/study_plan_process.php?action=delete&id=<?= $p['id'] ?>"
                       onclick="return confirm('Bạn có chắc muốn xóa kế hoạch này?');">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
