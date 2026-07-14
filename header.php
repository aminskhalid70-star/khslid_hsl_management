<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Hostel Inventory';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Hostel Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
    <aside class="sidebar">
        <div class="brand-panel">
            <div class="brand-icon">H</div>
            <div>
                <h2>Hostel Management</h2>
            </div>
        </div>
        <nav>
            <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="students.php" class="<?= $currentPage === 'students.php' ? 'active' : '' ?>">Students</a>
            <a href="rooms.php" class="<?= $currentPage === 'rooms.php' ? 'active' : '' ?>">Rooms</a>
            <a href="roster.php" class="<?= $currentPage === 'roster.php' ? 'active' : '' ?>">Sweeping Roster</a>
            <a href="staff.php" class="<?= $currentPage === 'staff.php' ? 'active' : '' ?>">Staff</a>
            <a href="complaints.php" class="<?= $currentPage === 'complaints.php' ? 'active' : '' ?>">Complaints</a>
            <a href="damage.php" class="<?= $currentPage === 'damage.php' ? 'active' : '' ?>">Damages</a>
            <a href="report.php" class="<?= $currentPage === 'report.php' ? 'active' : '' ?>">Reports</a>
            <a href="management.php" class="<?= $currentPage === 'management.php' ? 'active' : '' ?>">Management</a>
            <a href="auth/logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <h1><?= htmlspecialchars($pageTitle) ?></h1>
            </div>
            <div class="topbar-right">
                <form action="search.php" method="GET" class="search-box" id="searchForm">
                    <input id="searchInput" type="search" name="q" placeholder="Search students or rooms..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                    <button id="searchBtn" type="button" class="search-btn" aria-label="Search">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="2"></circle>
                        </svg>
                    </button>
                </form>
                <script>
                    (function(){
                        var btn = document.getElementById('searchBtn');
                        var input = document.getElementById('searchInput');
                        var form = document.getElementById('searchForm');
                        if (!btn || !input || !form) return;
                        btn.addEventListener('click', function(e){
                            var val = input.value.trim();
                            if (val === '') {
                                input.focus();
                                return;
                            }
                            form.submit();
                        });
                    })();
                </script>
                <div class="user-box">
                    <div class="user-avatar"><?= htmlspecialchars(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></div>
                    <div>
                        <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></strong>
                        <span><?= htmlspecialchars($_SESSION['user_role'] ?? 'manager') ?></span>
                    </div>
                </div>
            </div>
        </header>
