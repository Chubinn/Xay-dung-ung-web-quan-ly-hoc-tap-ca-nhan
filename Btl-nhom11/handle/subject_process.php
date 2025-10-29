<?php
// Tệp này nằm trong: Btl-nhom11/handle/subject_process.php

require_once '../functions/subject_functions.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    // ==========================
    // 🟩 THÊM MÔN HỌC
    // ==========================
    case 'add':
        $code = trim($_POST['subject_code'] ?? '');
        $name = trim($_POST['subject_name'] ?? '');
        $credits = intval($_POST['credits'] ?? 0);
        $lecturer = trim($_POST['lecturer'] ?? '');

        if (!empty($code) && !empty($name)) {
            if (addSubject($code, $name, $credits, $lecturer)) {
                header('Location: ../views/subject/subject_list.php?msg=add_success');
            } else {
                header('Location: ../views/subject/add_subject.php?error=add_failed');
            }
        } else {
            header('Location: ../views/subject/add_subject.php?error=missing_data');
        }
        break;

    // ==========================
    // 🟦 CẬP NHẬT MÔN HỌC
    // ==========================
    case 'edit': // ⚠️ đổi từ "update" → "edit" để trùng với form edit_subject.php
        $id = intval($_POST['id'] ?? 0);
        $code = trim($_POST['subject_code'] ?? '');
        $name = trim($_POST['subject_name'] ?? '');
        $credits = intval($_POST['credits'] ?? 0);
        $lecturer = trim($_POST['lecturer'] ?? '');

        if ($id > 0 && !empty($code) && !empty($name)) {
            if (updateSubject($id, $code, $name, $credits, $lecturer)) {
                header('Location: ../views/subject/subject_list.php?msg=edit_success');
            } else {
                header("Location: ../views/subject/edit_subject.php?id=$id&error=edit_failed");
            }
        } else {
            header("Location: ../views/subject/edit_subject.php?id=$id&error=missing_data");
        }
        break;

    // ==========================
    // 🟥 XÓA MÔN HỌC
    // ==========================
    case 'delete':
        $id = intval($_GET['id'] ?? 0);

        if ($id > 0) {
            if (deleteSubject($id)) {
                header('Location: ../views/subject/subject_list.php?msg=delete_success');
            } else {
                header('Location: ../views/subject/subject_list.php?error=delete_failed');
            }
        } else {
            header('Location: ../views/subject/subject_list.php?error=invalid_id');
        }
        break;

    // ==========================
    // Mặc định
    // ==========================
    default:
        header('Location: ../views/subject/subject_list.php');
        break;
}

exit;
?>
