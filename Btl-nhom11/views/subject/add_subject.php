<?php
// File: Btl-nhom11/views/subject/add_subject.php

require_once __DIR__ . '/../../functions/auth.php';
checkLogin(__DIR__ . '/../../index.php');

// Không cần require subject_functions.php ở đây
// vì form chỉ gửi dữ liệu sang handle/subject_process.php để xử lý

$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Thêm môn học mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/../menu.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>➕ Thêm môn học mới</h3>
        <a class="btn btn-secondary" href="../subject_list.php">⬅️ Quay lại</a>
    </div>

    <?php if ($error === 'add_failed'): ?>
        <div class="alert alert-danger">❌ Thêm môn học thất bại. Vui lòng thử lại.</div>
    <?php elseif ($error === 'missing_data'): ?>
        <div class="alert alert-warning">⚠️ Vui lòng nhập đầy đủ thông tin bắt buộc.</div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm">
        <form method="POST" action="../../handle/subject_process.php">
            <input type="hidden" name="action" value="add">

            <div class="mb-3">
                <label for="subject_code" class="form-label">Mã môn học <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subject_code" name="subject_code" required>
            </div>

            <div class="mb-3">
                <label for="subject_name" class="form-label">Tên môn học <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subject_name" name="subject_name" required>
            </div>

            <div class="mb-3">
                <label for="credits" class="form-label">Số tín chỉ</label>
                <input type="number" class="form-control" id="credits" name="credits" min="0" value="3">
            </div>

            <div class="mb-3">
                <label for="lecturer" class="form-label">Giảng viên phụ trách</label>
                <input type="text" class="form-control" id="lecturer" name="lecturer">
            </div>
            
            <button type="submit" class="btn btn-success mt-3">💾 Lưu Môn Học</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
