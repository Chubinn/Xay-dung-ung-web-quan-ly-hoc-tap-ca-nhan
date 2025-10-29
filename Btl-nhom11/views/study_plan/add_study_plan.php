<?php
require_once __DIR__ . '/../../functions/auth.php';
checkLogin(__DIR__ . '/../../index.php');
$currentUser = getCurrentUser();
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Thêm kế hoạch học tập</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../menu.php'; ?>

<div class="container mt-4">
    <h3>THÊM KẾ HOẠCH HỌC TẬP</h3>

    <?php if ($error === 'missing_data'): ?>
        <div class="alert alert-danger">Vui lòng nhập đủ các thông tin bắt buộc.</div>
    <?php elseif ($error === 'add_failed'): ?>
        <div class="alert alert-danger">Thêm kế hoạch thất bại. Vui lòng thử lại.</div>
    <?php endif; ?>

    <form action="../../handle/study_plan_process.php" method="post">
        <input type="hidden" name="action" value="add">
        <div class="mb-3">
            <label class="form-label">Tiêu đề *</label>
            <input class="form-control" name="title" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" name="description" rows="4"></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Ngày bắt đầu *</label>
                <input class="form-control" type="date" name="start_date" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Ngày kết thúc *</label>
                <input class="form-control" type="date" name="end_date" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option>Chưa bắt đầu</option>
                <option>Đang học</option>
                <option>Hoàn thành</option>
            </select>
        </div>

        <a class="btn btn-secondary" href="../list_study_plan.php">Hủy</a>
        <button class="btn btn-primary" type="submit">Lưu</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
