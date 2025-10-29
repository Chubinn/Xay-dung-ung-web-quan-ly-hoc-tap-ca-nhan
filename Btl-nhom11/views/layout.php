<?php
// views/layout.php - Unified layout for the application
if (!isset($pageTitle)) $pageTitle = 'FITDNU - Quản lý học tập cá nhân';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Use root-relative paths so assets load correctly regardless of the current URL path -->
    <link href="/css/footer.css" rel="stylesheet">
    <link href="/css/login.css" rel="stylesheet">
    <style>
        :root{
            --brand: #4f46e5; /* indigo */
            --accent: #f97316; /* orange */
            --muted: #6b7280;
            --bg: #f8fafc;
            --card-radius: 12px;
        }
        body { background: var(--bg); }
        .content-wrapper { min-height: calc(100vh - 160px); }
        .footer { background: #fff8f2; border-top: 1px solid #eee; }
        .app-card { border-radius: var(--card-radius); box-shadow: 0 6px 20px rgba(15,23,42,0.06); background: #fff; }
        .brand { color: var(--brand); }
        .accent { color: var(--accent); }
        .badge-priority-high { background:#ff6b6b; color:#fff; }
        .badge-priority-medium { background:#f59e0b; color:#fff; }
        .badge-priority-low { background:#10b981; color:#fff; }
        .status-badge { padding:4px 8px; border-radius:8px; font-size:0.85rem; }
        .sidebar { position: sticky; top:20px; }
        @media (max-width: 991px){ .sidebar{ position: static; margin-top:1rem } }
    </style>
</head>
<body>
    <?php include __DIR__ . '/menu.php'; ?>

    <main class="container py-4 content-wrapper">
        <?php if (isset($content)) echo $content; ?>
    </main>

    <footer class="footer text-center py-3">
        Copyright © 2025 - FITDNU
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
