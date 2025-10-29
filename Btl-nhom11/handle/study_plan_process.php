<?php
require_once __DIR__ . '/../functions/study_plan_functions.php';

// Lấy hành động từ form (POST hoặc GET)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    // === THÊM KẾ HOẠCH MỚI ===
    case 'add':
        // ... (phần xử lý dữ liệu không đổi) ...
        
        if (!empty($title) && !empty($start_date) && !empty($end_date)) {
            if (addStudyPlan($title, $description, $start_date, $end_date, $status)) {
                // SỬA: list_study_plan.php => study_plan_list.php
                header('Location: ../views/study_plan/study_plan_list.php?msg=add_success');
            } else {
                header('Location: ../views/study_plan/add_study_plan.php?error=add_failed');
            }
        } else {
            header('Location: ../views/study_plan/add_study_plan.php?error=missing_data');
        }
        break;

    // === CẬP NHẬT KẾ HOẠCH ===
    case 'update':
        // ... (phần xử lý dữ liệu không đổi) ...
        
        if ($id > 0 && !empty($title) && !empty($start_date) && !empty($end_date)) {
            if (updateStudyPlan($id, $title, $description, $start_date, $end_date, $status)) {
                // SỬA: list_study_plan.php => study_plan_list.php
                header('Location: ../views/study_plan/study_plan_list.php?msg=update_success');
            } else {
                header("Location: ../views/study_plan/edit_study_plan.php?id=$id&error=update_failed");
            }
        } else {
            header("Location: ../views/study_plan/edit_study_plan.php?id=$id&error=missing_data");
        }
        break;

    // === XÓA KẾ HOẠCH ===
    case 'delete':
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            if (deleteStudyPlan($id)) {
                // SỬA: list_study_plan.php => study_plan_list.php
                header('Location: ../views/study_plan/study_plan_list.php?msg=delete_success');
            } else {
                // SỬA: list_study_plan.php => study_plan_list.php
                header('Location: ../views/study_plan/study_plan_list.php?error=delete_failed');
            }
        } else {
            // SỬA: list_study_plan.php => study_plan_list.php
            header('Location: ../views/study_plan/study_plan_list.php?error=invalid_id');
        }
        break;

    // === MẶC ĐỊNH ===
    default:
        // SỬA: list_study_plan.php => study_plan_list.php
        header('Location: ../views/study_plan/study_plan_list.php');
        break;
}
exit;
?>