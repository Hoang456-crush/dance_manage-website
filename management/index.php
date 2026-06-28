<?php
session_start();

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/functions.php';

initializeDatabase(dbConnection());
$pdo = dbConnection();

require_once dirname(__DIR__) . '/config/actions.php';

$page = $_GET['page'] ?? 'feed';
$users = fetchUsers($pdo);
$activities = fetchActivities($pdo);
$schedules = function_exists('fetchSchedules') ? fetchSchedules($pdo) : [];
$teams = fetchTeams($pdo);
$current_user = null;
$currentUserId = getCurrentUserId();
if ($currentUserId !== null) {
  foreach ($users as $user) {
    if ((int)$user['id'] === $currentUserId) {
      $current_user = $user;
      break;
    }
  }
}

$artists = array_values(array_filter($users, function ($user) {
  return $user['role'] === 'artist';
}));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P&D Core | Management System</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar-transition { transition: transform 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800">

<?php if (!$current_user): ?>
    <?php include __DIR__ . '/shared/auth.php'; ?>

<?php else: ?>
    <!-- ==================== MAIN DASHBOARD ==================== -->
    <div class="flex h-screen overflow-hidden">
      <!-- Sidebar Navigation -->
      <?php include __DIR__ . '/shared/sidebar.php'; ?>

      <!-- Main Content Area -->
      <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Mobile Header -->
        <header class="md:hidden flex items-center justify-between p-4 bg-white border-b">
          <span class="text-lg font-bold">P&D CORE</span>
          <button onclick="toggleSidebar()">
            <i class="fas fa-bars text-xl"></i>
          </button>
        </header>

        <div class="flex-1 overflow-auto p-4 md:p-8">
            
                <?php
                $allowed_pages = ['feed', 'profile', 'roster', 'attendance', 'injuries', 'teams', 'dashboard','auth'];
                if (in_array($page, $allowed_pages)) {
                    if ($page === 'attendance') {
                        include __DIR__ . '/management/attendance.php';
                    } elseif (in_array($page, ['roster', 'injuries', 'teams', 'dashboard'])) {
                        if (in_array($current_user['role'], ['director', 'coach'])) {
                            include __DIR__ . "/management/{$page}.php";
                        } else {
                            include __DIR__ . '/shared/feed.php';
                        }
                    } else {
                        include __DIR__ . "/shared/{$page}.php";
                    }
                } else {
                    include __DIR__ . '/shared/feed.php';
                }
                ?>

        </div>
      </main>
    </div>

<?php endif; ?>

<script src="../js/main.js"></script>
</body>
</html>