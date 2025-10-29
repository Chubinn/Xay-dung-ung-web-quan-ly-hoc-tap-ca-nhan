<?php
require_once __DIR__ . '/../../functions/auth.php';
checkLogin('../../index.php');
require_once __DIR__ . '/../../functions/study_plan_functions.php';

$currentUser = getCurrentUser();

// Lấy id kế hoạch học tập từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Lấy thông tin kế hoạch theo ID
$plan = getStudyPlanById($id);
if (!$plan) {
    header('Location: ./list_study_plan.php?error=invalid_id');
    exit;
}

$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Sửa kế hoạch học tập</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../menu.php'; ?>

<div class="container mt-4">
    <h3 class="mb-3">SỬA KẾ HOẠCH HỌC TẬP</h3>

    <?php if ($error === 'missing_data'): ?>
        <div class="alert alert-danger">Vui lòng nhập đủ các thông tin bắt buộc.</div>
    <?php elseif ($error === 'update_failed'): ?>
        <div class="alert alert-danger">Cập nhật thất bại. Vui lòng thử lại.</div>
    <?php endif; ?>

    <form action="../../handle/study_plan_process.php" method="post">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= htmlspecialchars($plan['id']) ?>">

        <div class="mb-3">
            <label class="form-label">Tiêu đề *</label>
            <input type="text" class="form-control" name="title" required
                   value="<?= htmlspecialchars($plan['title']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($plan['description']) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Ngày bắt đầu *</label>
                <input type="date" class="form-control" name="start_date" required
                       value="<?= htmlspecialchars($plan['start_date']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Ngày kết thúc *</label>
                <input type="date" class="form-control" name="end_date" required
                       value="<?= htmlspecialchars($plan['end_date']) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="Chưa bắt đầu" <?= $plan['status'] === 'Chưa bắt đầu' ? 'selected' : '' ?>>Chưa bắt đầu</option>
                <option value="Đang học" <?= $plan['status'] === 'Đang học' ? 'selected' : '' ?>>Đang học</option>
                <option value="Hoàn thành" <?= $plan['status'] === 'Hoàn thành' ? 'selected' : '' ?>>Hoàn thành</option>
            </select>
        </div>

        <div class="mt-3">
            <a href="./list_study_plan.php" class="btn btn-secondary">Hủy</a>
            <button type="submit" class="btn btn-success">Cập nhật</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
