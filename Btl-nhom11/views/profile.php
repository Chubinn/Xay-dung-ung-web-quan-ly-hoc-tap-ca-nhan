<?php
require_once __DIR__ . '/../functions/auth.php';
checkLogin(__DIR__ . '/../index.php');
require_once __DIR__ . '/../functions/study_plan_functions.php';

$currentUser = getCurrentUser();
$plans = getAllStudyPlans();
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

$pageTitle = 'Hồ sơ cá nhân';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Hồ sơ của <?= htmlspecialchars($currentUser['username'] ?? 'Người dùng') ?></h3>
    <a class="btn btn-outline-secondary" href="../views/list_study_plan.php">Xem kế hoạch</a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-3">
            <h5>Thông tin cơ bản</h5>
            <p><strong>Username:</strong> <?= htmlspecialchars($currentUser['username'] ?? '-') ?></p>
            <p><strong>Role:</strong> <?= htmlspecialchars($currentUser['role'] ?? 'user') ?></p>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-3">
            <h5>Kế hoạch học tập</h5>
            <?php if (count($plans) === 0): ?>
                <p class="text-muted">Bạn chưa tạo kế hoạch nào.</p>
            <?php else: ?>
                <ul class="list-group">
                    <?php foreach ($plans as $p): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= htmlspecialchars($p['title']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($p['start_date']) ?> → <?= htmlspecialchars($p['end_date']) ?></small>
                            </div>
                            <div>
                                <a class="btn btn-sm btn-primary" href="study_plan/edit_study_plan.php?id=<?= $p['id'] ?>">Sửa</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
