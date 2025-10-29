<?php
require_once __DIR__ . '/db_connection.php';

/**
 * Lấy danh sách tất cả kế hoạch học tập
 */
function getAllStudyPlans() {
    $conn = getDbConnection();
    $plans = [];

    $sql = "SELECT id, title, description, start_date, end_date, status 
            FROM study_plans ORDER BY start_date DESC";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $plans[] = $row;
        }
        mysqli_free_result($result);
    } else {
        error_log("SQL Error in getAllStudyPlans(): " . mysqli_error($conn));
    }

    mysqli_close($conn);
    return $plans;
}

/**
 * Thêm kế hoạch học tập mới
 */
function addStudyPlan($title, $description, $start_date, $end_date, $status) {
    $conn = getDbConnection();
    $sql = "INSERT INTO study_plans (title, description, start_date, end_date, status)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        error_log("Prepare failed in addStudyPlan(): " . mysqli_error($conn));
        mysqli_close($conn);
        return false;
    }

    mysqli_stmt_bind_param($stmt, "sssss", $title, $description, $start_date, $end_date, $status);
    $success = mysqli_stmt_execute($stmt);

    if (!$success) {
        error_log("Execute failed in addStudyPlan(): " . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $success;
}

/**
 * Lấy thông tin kế hoạch học tập theo ID
 */
function getStudyPlanById($id) {
    $conn = getDbConnection();
    $sql = "SELECT id, title, description, start_date, end_date, status 
            FROM study_plans WHERE id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        error_log("Prepare failed in getStudyPlanById(): " . mysqli_error($conn));
        mysqli_close($conn);
        return null;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $plan = mysqli_fetch_assoc($result) ?: null;

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $plan;
}

/**
 * Cập nhật kế hoạch học tập
 */
function updateStudyPlan($id, $title, $description, $start_date, $end_date, $status) {
    $conn = getDbConnection();
    $sql = "UPDATE study_plans 
            SET title = ?, description = ?, start_date = ?, end_date = ?, status = ?
            WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        error_log("Prepare failed in updateStudyPlan(): " . mysqli_error($conn));
        mysqli_close($conn);
        return false;
    }

    mysqli_stmt_bind_param($stmt, "sssssi", $title, $description, $start_date, $end_date, $status, $id);
    $success = mysqli_stmt_execute($stmt);

    if (!$success) {
        error_log("Execute failed in updateStudyPlan(): " . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $success;
}

/**
 * Xóa kế hoạch học tập
 */
function deleteStudyPlan($id) {
    $conn = getDbConnection();
    $sql = "DELETE FROM study_plans WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        error_log("Prepare failed in deleteStudyPlan(): " . mysqli_error($conn));
        mysqli_close($conn);
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    $success = mysqli_stmt_execute($stmt);

    if (!$success) {
        error_log("Execute failed in deleteStudyPlan(): " . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $success;
}
?>
