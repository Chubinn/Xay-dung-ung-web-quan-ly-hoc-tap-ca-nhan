<?php
require_once __DIR__ . '/../../functions/study_plan_functions.php';
$plans = getAllStudyPlans();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách kế hoạch học tập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-center mb-4">📘 Danh sách kế hoạch học tập</h2>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success text-center">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger text-center">
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="text-end mb-3">
        <a href="add_study_plan.php" class="btn btn-primary">➕ Thêm kế hoạch</a>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark text-center">
            <tr>
                <th>#</th>
                <th>Tiêu đề</th>
                <th>Mô tả</th>
                <th>Ngày bắt đầu</th>
                <th>Ngày kết thúc</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody class="text-center">
            <?php if (!empty($plans)): ?>
                <?php foreach ($plans as $plan): ?>
                    <tr>
                        <td><?= $plan['id'] ?></td>
                        <td><?= htmlspecialchars($plan['title']) ?></td>
                        <td><?= htmlspecialchars($plan['description']) ?></td>
                        <td><?= $plan['start_date'] ?></td>
                        <td><?= $plan['end_date'] ?></td>
                        <td><?= htmlspecialchars($plan['status']) ?></td>
                        <td>
                            <a href="edit_study_plan.php?id=<?= $plan['id'] ?>" class="btn btn-sm btn-warning">✏️ Sửa</a>
                            <a href="../handle/study_plan_process.php?action=delete&id=<?= $plan['id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Bạn có chắc muốn xóa kế hoạch này không?');">
                               🗑️ Xóa
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Chưa có kế hoạch học tập nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
