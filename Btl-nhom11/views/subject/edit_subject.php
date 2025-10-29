<?php
// Tệp này nằm trong: Btl-nhom11/views/subject/edit_subject.php

require_once __DIR__ . '/../../functions/auth.php';
require_once __DIR__ . '/../../functions/subject_functions.php';
checkLogin(__DIR__ . '/../../index.php');

// Lấy id môn học cần sửa
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: subject_list.php?error=missing_id");
    exit();
}

// Lấy thông tin môn học theo id
$subject = getSubjectById($id);

if (!$subject) {
    header("Location: subject_list.php?error=subject_not_found");
    exit();
}

$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Sửa thông tin môn học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/../menu.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>✏️ CHỈNH SỬA MÔN HỌC</h3>
        <a class="btn btn-secondary" href="subject_list.php">Quay lại</a>
    </div>

    <?php if ($error === 'edit_failed'): ?>
        <div class="alert alert-danger">⚠️ Lỗi: Cập nhật môn học thất bại, vui lòng thử lại.</div>
    <?php elseif ($error === 'missing_data'): ?>
        <div class="alert alert-warning">⚠️ Lỗi: Vui lòng điền đầy đủ thông tin bắt buộc.</div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <form method="POST" action="../../handle/subject_process.php">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= htmlspecialchars($subject['id']) ?>">

            <div class="mb-3">
                <label for="subject_code" class="form-label">Mã môn học (*)</label>
                <input type="text" class="form-control" id="subject_code" name="subject_code"
                       value="<?= htmlspecialchars($subject['subject_code']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="subject_name" class="form-label">Tên môn học (*)</label>
                <input type="text" class="form-control" id="subject_name" name="subject_name"
                       value="<?= htmlspecialchars($subject['subject_name']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="credits" class="form-label">Số tín chỉ</label>
                <input type="number" class="form-control" id="credits" name="credits" min="0"
                       value="<?= htmlspecialchars($subject['credits']) ?>">
            </div>

            <div class="mb-3">
                <label for="lecturer" class="form-label">Giảng viên</label>
                <input type="text" class="form-control" id="lecturer" name="lecturer"
                       value="<?= htmlspecialchars($subject['lecturer']) ?>">
            </div>

            <button type="submit" class="btn btn-success mt-3">💾 Lưu Thay Đổi</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
