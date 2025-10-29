<?php
require_once __DIR__ . '/../functions/auth.php';
checkLogin(__DIR__ . '/../index.php');

$pageTitle = 'Thống kê học tập';
ob_start();
?>

<h2 class="text-primary mb-4">📊 Thống kê học tập</h2>

<div class="row">
    <!-- Tổng số môn học -->
    <div class="col-md-4">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title text-secondary">Tổng số môn học</h5>
                <p class="display-5 fw-bold text-primary">
                    <?php
                    $subjectsFile = __DIR__ . '/../data/subjects.json';
                    $subjects = file_exists($subjectsFile) ? json_decode(file_get_contents($subjectsFile), true) : [];
                    echo count($subjects);
                    ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Tổng số kế hoạch học tập -->
    <div class="col-md-4">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title text-secondary">Tổng kế hoạch học tập</h5>
                <p class="display-5 fw-bold text-success">
                    <?php
                    $plansFile = __DIR__ . '/../data/study_plans.json';
                    $plans = file_exists($plansFile) ? json_decode(file_get_contents($plansFile), true) : [];
                    echo count($plans);
                    ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Tổng số giờ học (tính từ các kế hoạch) -->
    <div class="col-md-4">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title text-secondary">Tổng số giờ học dự kiến</h5>
                <p class="display-5 fw-bold text-danger">
                    <?php
                    $totalHours = 0;
                    foreach ($plans as $plan) {
                        $totalHours += isset($plan['hours']) ? (int)$plan['hours'] : 0;
                    }
                    echo $totalHours;
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">
<p class="text-muted">💡 Gợi ý: Bạn có thể mở rộng phần thống kê này bằng biểu đồ hoặc dữ liệu trung bình điểm trong tương lai.</p>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
