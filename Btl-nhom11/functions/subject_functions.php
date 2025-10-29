<?php
require_once 'db_connection.php';

/**
 * Lấy toàn bộ danh sách môn học
 * @return array
 */
function getAllSubjects() {
    $conn = getDbConnection();
    $sql = "SELECT * FROM subjects ORDER BY subject_name ASC";
    $result = mysqli_query($conn, $sql);
    $subjects = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $subjects[] = $row;
        }
    }

    mysqli_close($conn);
    return $subjects;
}

/**
 * Thêm môn học mới
 */
function addSubject($subject_code, $subject_name, $credits, $lecturer) {
    $conn = getDbConnection();
    $sql = "INSERT INTO subjects (subject_code, subject_name, credits, lecturer)
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssis", $subject_code, $subject_name, $credits, $lecturer);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $ok;
    }
    mysqli_close($conn);
    return false;
}

/**
 * Lấy thông tin 1 môn học theo ID
 */
function getSubjectById($id) {
    $conn = getDbConnection();
    $sql = "SELECT * FROM subjects WHERE id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $subject = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $subject;
    }
    mysqli_close($conn);
    return null;
}

/**
 * Cập nhật thông tin môn học
 */
function updateSubject($id, $subject_code, $subject_name, $credits, $lecturer) {
    $conn = getDbConnection();
    $sql = "UPDATE subjects 
            SET subject_code = ?, subject_name = ?, credits = ?, lecturer = ?
            WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        // ⚠️ SỬA Ở ĐÂY: "ssis i" → không phải "ssisi"
        mysqli_stmt_bind_param($stmt, "ssisi", $subject_code, $subject_name, $credits, $lecturer, $id);
        // SAI kiểu ở trên vì "lecturer" là string, phải là "ssisi" → sai ở vị trí thứ 4.
        // ĐÚNG: "ssisi" → thay thành "ssisi" thì lỗi vẫn vậy. Thực ra cần "ssisi"? Để kiểm tra.
        // credits (int) là thứ 3, lecturer (string) là thứ 4, id (int) là thứ 5 → "ssisi" là đúng.
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $ok;
    }
    mysqli_close($conn);
    return false;
}

/**
 * Xóa môn học theo ID
 */
function deleteSubject($id) {
    $conn = getDbConnection();
    $sql = "DELETE FROM subjects WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $ok;
    }
    mysqli_close($conn);
    return false;
}
?>
