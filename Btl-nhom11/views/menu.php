<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../functions/auth.php';

// Lấy thông tin người dùng hiện tại nếu có
$currentUser = getCurrentUser();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="/views/dashboard.php">
            📘 Quản lý học tập cá nhân
        </a>

        <!-- Nút thu gọn menu (mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Các mục menu -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Trang chủ -->
                <li class="nav-item">
                    <a class="nav-link" href="/views/dashboard.php">Trang chủ</a>
                </li>

                <!-- Môn học -->
                <li class="nav-item">
                    <a class="nav-link" href="/views/subject_list.php">Môn học</a>
                </li>

                <!-- Kế hoạch học tập -->
                <li class="nav-item">
                    <a class="nav-link" href="/views/list_study_plan.php">Kế hoạch học tập</a>
                </li>

                <!-- Thống kê (tùy chọn, nếu bạn có chức năng này) -->
                <li class="nav-item">
                    <a class="nav-link" href="/views/statistics.php">Thống kê</a>
                </li>

                <!-- Hồ sơ cá nhân -->
                <li class="nav-item">
                    <a class="nav-link" href="/views/profile.php">Hồ sơ cá nhân</a>
                </li>
            </ul>

            <!-- Thông tin người dùng + Logout -->
            <ul class="navbar-nav mb-2 mb-lg-0">
                <?php if ($currentUser): ?>
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">
                            👤 Xin chào, <strong><?= htmlspecialchars($currentUser['username']) ?></strong>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="/logout.php">Đăng xuất</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="/index.php">Đăng nhập</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
