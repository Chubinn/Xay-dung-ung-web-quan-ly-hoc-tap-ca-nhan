<?php
// views/dashboard.php (refactored dashboard with tabbed sections)
session_start();
require_once __DIR__ . '/../functions/db_connection.php';
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/subject_functions.php';
require_once __DIR__ . '/../functions/study_plan_functions.php';

// Yêu cầu đăng nhập để xem dashboard
checkLogin(__DIR__ . '/../index.php');

// Lấy dữ liệu thực từ functions nếu có
$subjects = [];
$plans = [];
try {
    $subjects = function_exists('getAllSubjects') ? getAllSubjects() : [];
} catch (Throwable $e) {
    $subjects = [];
}
try {
    $plans = function_exists('getAllStudyPlans') ? getAllStudyPlans() : [];
} catch (Throwable $e) {
    $plans = [];
}

// Dữ liệu phụ trợ (nếu chưa có DB) — dùng sample nhẹ cho phần Overview
$tasks = [
    ["id" => 1, "title" => "Học chương 1 - Toán rời rạc", "subject" => "Toán", "due" => "2025-11-02", "priority" => "Cao", "done" => false],
    ["id" => 2, "title" => "Bài tập Java - OOP", "subject" => "Lập trình", "due" => "2025-10-30", "priority" => "Trung bình", "done" => false],
    ["id" => 3, "title" => "Đọc bài luận Tiếng Anh", "subject" => "Tiếng Anh", "due" => "2025-11-05", "priority" => "Thấp", "done" => true]
];

$goals = [["id" => 1, "title" => "Hoàn thành module OOP", "progress" => 40]];
$notes = [["id" => 1, "title" => "Mẹo học tốt", "content" => "Học đều mỗi ngày ít nhất 1 tiếng..."]];

$pageTitle = 'Dashboard - Quản lý học tập cá nhân';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">📚 Quản lý học tập cá nhân</h2>
        <p class="text-muted mb-0">Theo dõi, tổ chức và hoàn thành mục tiêu học tập của bạn.</p>
    </div>
    <div>
        <button class="btn btn-outline-secondary me-2" onclick="exportCSV()">Xuất CSV</button>
        <a href="../views/subject_list.php" class="btn btn-primary">Mở đầy đủ</a>
    </div>
</div>

<!-- Nav tabs (Bootstrap pills) -->
<ul class="nav nav-pills mb-3" id="dashboardTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="overview-tab" data-bs-toggle="pill" data-bs-target="#overview" type="button" role="tab">Tổng quan</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="subjects-tab" data-bs-toggle="pill" data-bs-target="#subjects" type="button" role="tab">Môn học</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="plans-tab" data-bs-toggle="pill" data-bs-target="#plans" type="button" role="tab">Kế hoạch</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="stats-tab" data-bs-toggle="pill" data-bs-target="#stats" type="button" role="tab">Thống kê</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="profile-tab" data-bs-toggle="pill" data-bs-target="#profile" type="button" role="tab">Hồ sơ</button>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane fade show active" id="overview" role="tabpanel">
    <!-- Existing overview content -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <h6 class="text-muted">Nhiệm vụ</h6>
                <h3><?= count(array_filter($tasks, fn($t)=>!$t['done'])) ?> đang chờ</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h6 class="text-muted">Số môn học</h6>
                <h3><?= count($subjects) ?> môn</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h6 class="text-muted">Mục tiêu</h6>
                <h3><?= count($goals) ?> mục tiêu</h3>
            </div>
        </div>
    </div>

        <div class="card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold">📝 Danh sách nhiệm vụ</h5>
                        <div class="d-flex gap-2">
                                <input type="text" id="search" class="form-control" placeholder="Tìm nhiệm vụ...">
                                <button class="btn btn-sm btn-success" id="addTaskBtn">+ Thêm</button>
                        </div>
                </div>

                <table class="table table-hover align-middle">
                        <thead>
                                <tr>
                                        <th>Tiêu đề</th>
                                        <th>Môn học</th>
                                        <th>Hạn</th>
                                        <th>Độ ưu tiên</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                </tr>
                        </thead>
                        <tbody id="taskTable">
                                <!-- Rendered by JS -->
                        </tbody>
                </table>
        </div>

        <!-- Edit Task Modal -->
        <div class="modal fade" id="taskModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Chỉnh sửa nhiệm vụ</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="taskForm">
                            <input type="hidden" id="taskIndex">
                            <div class="mb-3">
                                <label class="form-label">Tiêu đề</label>
                                <input type="text" id="taskTitle" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Môn học</label>
                                <input type="text" id="taskSubject" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hạn</label>
                                <input type="date" id="taskDue" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Độ ưu tiên</label>
                                <select id="taskPriority" class="form-select">
                                    <option value="Cao">Cao</option>
                                    <option value="Trung bình">Trung bình</option>
                                    <option value="Thấp">Thấp</option>
                                </select>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="taskDone">
                                <label class="form-check-label" for="taskDone">Hoàn thành</label>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-primary" id="saveTaskBtn">Lưu</button>
                    </div>
                </div>
            </div>
        </div>

    <div class="row g-3 mb-4">
        <?php foreach (array_slice($subjects,0,3) as $s): ?>
            <div class="col-md-4">
                <div class="card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold"><?= htmlspecialchars($s['subject_name'] ?? $s['name'] ?? '') ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($s['lecturer'] ?? $s['teacher'] ?? '') ?></small>
                        </div>
                        <div class="rounded-circle bg-light p-3"><?= htmlspecialchars(($s['subject_name'] ?? $s['name'] ?? ' ')[0]) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

  </div>

  <div class="tab-pane fade" id="subjects" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>📚 Môn học</h4>
        <a href="subject/subject_list.php" class="btn btn-sm btn-primary">Xem đầy đủ</a>
    </div>
    <div class="table-responsive">
    <table class="table table-striped">
        <thead class="table-dark">
            <tr><th>#</th><th>Mã</th><th>Tên</th><th>Tín chỉ</th><th>Giảng viên</th></tr>
        </thead>
        <tbody>
        <?php if (!empty($subjects)): ?>
            <?php foreach (array_slice($subjects,0,10) as $i => $sub): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= htmlspecialchars($sub['subject_code'] ?? '') ?></td>
                    <td><?= htmlspecialchars($sub['subject_name'] ?? $sub['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($sub['credits'] ?? '') ?></td>
                    <td><?= htmlspecialchars($sub['lecturer'] ?? $sub['teacher'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">Chưa có môn học.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
  </div>

  <div class="tab-pane fade" id="plans" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>🗂 Kế hoạch học tập</h4>
        <a href="study_plan/study_plan_list.php" class="btn btn-sm btn-primary">Xem đầy đủ</a>
    </div>
    <div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light"><tr><th>ID</th><th>Tiêu đề</th><th>Ngày bắt đầu</th><th>Ngày kết thúc</th><th>Trạng thái</th></tr></thead>
        <tbody>
        <?php if (!empty($plans)): ?>
            <?php foreach (array_slice($plans,0,10) as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['id']) ?></td>
                    <td><?= htmlspecialchars($p['title']) ?></td>
                    <td><?= htmlspecialchars($p['start_date']) ?></td>
                    <td><?= htmlspecialchars($p['end_date']) ?></td>
                    <td><?= htmlspecialchars($p['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">Chưa có kế hoạch.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
  </div>

  <div class="tab-pane fade" id="stats" role="tabpanel">
    <h4 class="mb-3">📊 Thống kê</h4>
    <div class="row">
        <div class="col-md-4"><div class="card p-3"><h6>Tổng môn học</h6><h3><?= count($subjects) ?></h3></div></div>
        <div class="col-md-4"><div class="card p-3"><h6>Tổng kế hoạch</h6><h3><?= count($plans) ?></h3></div></div>
        <div class="col-md-4"><div class="card p-3"><h6>Tổng giờ dự kiến</h6><h3>
            <?php $totalHours = 0; foreach ($plans as $plan) { $totalHours += isset($plan['hours']) ? (int)$plan['hours'] : 0; } echo $totalHours; ?>
        </h3></div></div>
    </div>
    <div class="card mt-3 p-3"><canvas id="progressChart" height="80"></canvas></div>
  </div>

  <div class="tab-pane fade" id="profile" role="tabpanel">
    <?php $currentUser = getCurrentUser(); ?>
    <h4>Hồ sơ</h4>
    <div class="card p-3">
        <p><strong>Username:</strong> <?= htmlspecialchars($currentUser['username'] ?? '-') ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($currentUser['role'] ?? '-') ?></p>
        <a href="profile.php" class="btn btn-sm btn-outline-primary">Xem hồ sơ chi tiết</a>
    </div>
  </div>

</div>
 
<!-- Layout: main + sidebar -->
<div class="row mt-4">
    <div class="col-lg-9">
        <!-- main already contains tab content above -->
    </div>
    <div class="col-lg-3">
        <aside class="sidebar">
            <?php ob_start(); ?>
            <div class="app-card p-3 mb-3">
                <h6 class="mb-2 brand">Tổng quan nhanh</h6>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Môn học</small>
                        <strong><?= count($subjects) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Kế hoạch</small>
                        <strong><?= count($plans) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Nhiệm vụ</small>
                        <strong><?= count(array_filter($tasks, fn($t)=>!$t['done'])) ?></strong>
                    </div>
                </div>
            </div>

            <div class="app-card p-3 mb-3">
                <h6 class="mb-2">Upcoming</h6>
                <?php $upcoming = array_filter($tasks, fn($t)=> strtotime($t['due']) <= strtotime('+7 days')); ?>
                <?php if (!empty($upcoming)): ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($upcoming as $u): ?>
                            <li class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <small><?= htmlspecialchars($u['title']) ?></small>
                                    <small class="text-muted"><?= htmlspecialchars($u['due']) ?></small>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0">Không có nhiệm vụ sắp tới trong 7 ngày.</p>
                <?php endif; ?>
            </div>

            <div class="app-card p-3 mb-3">
                <h6 class="mb-2">Hành động nhanh</h6>
                <a class="btn btn-sm btn-primary w-100 mb-2" href="subject/add_subject.php">+ Thêm môn học</a>
                <a class="btn btn-sm btn-outline-primary w-100" href="study_plan/add_study_plan.php">+ Thêm kế hoạch</a>
            </div>

            <?php $sidebar = ob_get_clean(); echo $sidebar; ?>
        </aside>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let seconds = 1500, running = false, timer;
function updateTimer() {
    const m = String(Math.floor(seconds / 60)).padStart(2,'0');
    const s = String(seconds % 60).padStart(2,'0');
    const el = document.getElementById("timer");
    if (el) el.textContent = `${m}:${s}`;
}
function startPomodoro() {
    if (running) return;
    running = true;
    timer = setInterval(() => {
        if (--seconds <= 0) { clearInterval(timer); alert('Hoàn thành phiên làm việc!'); }
        updateTimer();
    }, 1000);
}
function resetPomodoro() {
    clearInterval(timer); running = false; seconds = 1500; updateTimer();
}
updateTimer();

// Biểu đồ Chart.js
const ctx = document.getElementById('progressChart')?.getContext('2d');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['T2','T3','T4','T5','T6','T7','CN'],
            datasets: [{ label: 'Giờ học', data: [2,3,1.5,4,2.5,3,2], borderColor: 'var(--brand)', fill: true, tension: 0.4 }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
}

// Task management (stored in localStorage)
const STORAGE_KEY = 'btl_tasks_v1';
let tasks = [];
// initial tasks passed from server-side PHP
const initialTasks = <?= json_encode($tasks, JSON_UNESCAPED_UNICODE) ?>;

function loadTasks() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (raw) tasks = JSON.parse(raw);
        else { tasks = initialTasks || []; localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks)); }
    } catch (e) { tasks = initialTasks || []; }
}

function saveTasks() { localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks)); }

function renderTasks(filter = ''){
    const tbody = document.getElementById('taskTable');
    tbody.innerHTML = '';
    tasks.forEach((t, idx) => {
        if (filter && !t.title.toLowerCase().includes(filter.toLowerCase())) return;
        const tr = document.createElement('tr');
        if (t.done) tr.classList.add('table-success');
        tr.innerHTML = `
            <td>${escapeHtml(t.title)}</td>
            <td>${escapeHtml(t.subject)}</td>
            <td>${escapeHtml(t.due)}</td>
            <td>${priorityBadge(t.priority)}</td>
            <td>${t.done ? '<span class="badge bg-success">Hoàn thành</span>' : '<span class="badge bg-secondary">Chưa xong</span>'}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary me-1" onclick="openEdit(${idx})">Sửa</button>
                <button class="btn btn-sm btn-outline-danger" onclick="removeTask(${idx})">Xóa</button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function escapeHtml(str){ return String(str||'').replace(/[&<>"']/g, s=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;" })[s]); }

function priorityBadge(p){
    const cls = p === 'Cao' ? 'badge-priority-high' : (p === 'Trung bình' ? 'badge-priority-medium' : 'badge-priority-low');
    return `<span class="status-badge ${cls}">${escapeHtml(p)}</span>`;
}

function openEdit(index){
    const modal = new bootstrap.Modal(document.getElementById('taskModal'));
    const t = tasks[index];
    document.getElementById('taskIndex').value = index;
    document.getElementById('taskTitle').value = t.title || '';
    document.getElementById('taskSubject').value = t.subject || '';
    document.getElementById('taskDue').value = t.due || '';
    document.getElementById('taskPriority').value = t.priority || 'Trung bình';
    document.getElementById('taskDone').checked = !!t.done;
    modal.show();
}

function openAdd(){
    const modal = new bootstrap.Modal(document.getElementById('taskModal'));
    document.getElementById('taskIndex').value = '';
    document.getElementById('taskForm').reset();
    modal.show();
}

function removeTask(index){
    if (!confirm('Bạn có chắc muốn xóa nhiệm vụ này?')) return;
    tasks.splice(index,1); saveTasks(); renderTasks(document.getElementById('search').value);
}

document.getElementById('addTaskBtn')?.addEventListener('click', ()=> openAdd());
document.getElementById('saveTaskBtn')?.addEventListener('click', ()=>{
    const idx = document.getElementById('taskIndex').value;
    const title = document.getElementById('taskTitle').value.trim();
    if (!title) return alert('Tiêu đề không được để trống');
    const subject = document.getElementById('taskSubject').value.trim();
    const due = document.getElementById('taskDue').value;
    const priority = document.getElementById('taskPriority').value;
    const done = document.getElementById('taskDone').checked;
    const payload = { title, subject, due, priority, done };
    if (idx === '') tasks.unshift(payload);
    else tasks[idx] = payload;
    saveTasks();
    const modalEl = document.getElementById('taskModal');
    bootstrap.Modal.getInstance(modalEl).hide();
    renderTasks(document.getElementById('search').value);
});

document.getElementById('search')?.addEventListener('input', (e)=> renderTasks(e.target.value));

function exportCSV() {
    let csv = 'Tiêu đề,Môn học,Hạn,Ưu tiên,Trạng thái\\n';
    tasks.forEach(t=>{
        csv += `"${(t.title||'').replace(/"/g,'""')}","${(t.subject||'').replace(/"/g,'""')}","${t.due||''}","${t.priority||''}","${t.done? 'Hoàn thành':'Chưa xong'}"\\n`;
    });
    const blob = new Blob([csv], { type: 'text/csv' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'tasks.csv';
    a.click();
}

// Init
loadTasks(); renderTasks();

</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>