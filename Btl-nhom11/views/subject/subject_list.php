<?php
require_once __DIR__ . '/../../functions/subject_functions.php';
$subjects = getAllSubjects();

$pageTitle = 'Danh sách môn học';
ob_start();
?>

<div class="mt-2">
    <h2 class="mb-3">📘 DANH SÁCH MÔN HỌC</h2>
    <a href="add_subject.php" class="btn btn-primary mb-3">+ Thêm môn học</a>

    <div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Mã môn</th>
                <th>Tên môn học</th>
                <th>Số tín chỉ</th>
                <th>Giảng viên</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($subjects)) : ?>
                <?php foreach ($subjects as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['id']) ?></td>
                        <td><?= htmlspecialchars($s['subject_code']) ?></td>
                        <td><?= htmlspecialchars($s['subject_name']) ?></td>
                        <td><?= htmlspecialchars($s['credits']) ?></td>
                        <td><?= htmlspecialchars($s['lecturer']) ?></td>
                        <td>
                            <a href="edit_subject.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                     <a href="../../handle/subject_process.php?action=delete&id=<?= $s['id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Bạn có chắc muốn xóa môn học này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">Chưa có môn học nào</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>
