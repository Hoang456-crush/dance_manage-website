<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/config/env.php'; // Load environment variables/constants

// Initialize database connection and schema first
$pdo = dbConnection();
initializeDatabase($pdo);

// Set custom session handler to store sessions in the database, then start session
require_once __DIR__ . '/config/session_handler.php';
$sessionHandler = new DatabaseSessionHandler($pdo);
session_set_save_handler($sessionHandler, true);
session_start();

// Ensure a CSRF token is available for all sessions.
generateCsrfToken();

// Load PHPMailer
require_once __DIR__ . '/vendor/autoload.php';

// Sanitize page parameter to prevent directory traversal. This adds defense-in-depth to the whitelist check.
$page = basename($_GET['page'] ?? 'dashboard');
$users = fetchUsers($pdo);
$activities = fetchActivities($pdo);
$teams = fetchTeams($pdo);
$schedules = function_exists('fetchSchedules') ? fetchSchedules($pdo) : [];
$current_user = null;
$currentUserId = getCurrentUserId();
$error_message = null;
if ($currentUserId !== null) {  
  foreach ($users as $user) {
    if ((int)$user['id'] === $currentUserId) {
      $current_user = $user;
      break;
    }
  }
}

// Determine which auth form to show initially if not logged in
$lastAuthForm = $_SESSION['last_auth_form'] ?? 'login';
unset($_SESSION['last_auth_form']); // Clear it after use so it doesn't persist across unrelated page loads

$artists = array_values(array_filter($users, function ($user) {
  return $user['role'] === 'artist';
}));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Validate CSRF token for all POST requests
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_message'] = 'Security error: Invalid request token. Please try again.';
        header('Location: index.php');
        exit;
    }

    $actions_requiring_captcha = ['login', 'signup'];

    // --- Handle actions requiring reCAPTCHA ---
    if (in_array($_POST['action'], $actions_requiring_captcha)) {
        if (isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])) {
            $secret = RECAPTCHA_SECRET_KEY;
            $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response']);
            $responseData = json_decode($verifyResponse);
            if (!$responseData->success) {
                $error_message = 'reCAPTCHA verification failed. Please try again.'; // Stop processing
            } else {
                // reCAPTCHA successful, process the action
                require_once __DIR__ . '/config/actions.php';
            }
        } else {
            $error_message = 'Please complete the reCAPTCHA.'; // Stop processing
        } // No else for reCAPTCHA failure, the error_message will be displayed
    } else {
        // --- Handle actions that DO NOT require reCAPTCHA ---
        // These actions are only available to logged-in users anyway,
        // so they are implicitly protected.
        if ($currentUserId === null) {
            $_SESSION['error_message'] = 'You must be logged in to perform this action.';
            header('Location: index.php');
            exit;
        }
        require_once __DIR__ . '/config/actions.php';
    }
}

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
    <!-- Google reCAPTCHA Script -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        /* Center the reCAPTCHA widget */
        .g-recaptcha { display: inline-block; }
        .sidebar-transition { transition: transform 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800">

<?php if ($current_user): // User is logged in, show main dashboard ?>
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
                // --- Secure & Declarative Routing ---
                $is_manager = in_array($current_user['role'], ['director', 'coach']);
                $is_director = $current_user['role'] === 'director';

                $page_map = [
                    // Shared pages
                    'feed' => 'shared/feed.php',
                    'profile' => 'shared/profile.php',
                    'otp_verify' => 'shared/otp_verify.php',

                    // Role-based dashboard
                    'dashboard' => $is_manager ? 'management/dashboard.php' : 'artist/dashboard.php',

                    // Role-based teams page
                    'teams' => $is_manager ? 'management/teams.php' : 'artist/teams.php',

                    // Artist-specific pages
                    'attendance' => $is_manager ? 'management/attendance.php' : 'artist/attendance.php', // Assuming artists have a view

                    // Manager-only pages
                    'roster' => $is_manager ? 'management/roster.php' : 'artist/dashboard.php', // Fallback to dashboard
                    'injuries' => $is_manager ? 'management/injuries.php' : 'artist/dashboard.php', // Fallback to dashboard

                    // Director-only pages
                    'authorization' => $is_director ? 'authorization.php' : 'shared/feed.php', // Fallback to feed
                ];

                // Check if the requested page is defined in our map
                if (array_key_exists($page, $page_map)) {
                    $file_to_include = $page_map[$page];
                    // Final check to ensure the resolved file exists before including
                    if (file_exists(__DIR__ . '/' . $file_to_include)) {
                        include __DIR__ . '/' . $file_to_include;
                    } else {
                        // Fallback if a file is misconfigured in the map
                        include __DIR__ . ($is_manager ? '/management/dashboard.php' : '/artist/dashboard.php');
                    }
                } else {
                    // Default to the user's dashboard if the page is not in the map
                    if (in_array($current_user['role'], ['director', 'coach'])) {
                        include __DIR__ . '/management/dashboard.php';
                    } else {
                        include __DIR__ . '/artist/dashboard.php';
                    }
                }
                ?>

        </div>
      </main>
<?php else: // Not logged in and not in OTP flow, show initial auth screen ?>
    <?php include __DIR__ . '/shared/auth.php'; ?>
<?php endif; ?>

<script src="js/main.js"></script>
<?php if (!$current_user): // Only if not logged in ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const initialAuthForm = '<?= $lastAuthForm ?>';
            toggleAuth(initialAuthForm);
        });
    </script>
<?php endif; ?>
</body>
</html>

<!-- Thay thế cho <script src="js/main.js"></script> -->
<script>
function toggleAuth(type, element = null) {
    const loginForm = document.getElementById('form-login');
    const signupForm = document.getElementById('form-signup');
    const btnLogin = document.getElementById('btn-show-login');
    const btnSignup = document.getElementById('btn-show-signup');

    // Tự động bắt cặp nút nếu gọi từ DOMContentLoaded
    if (!element) {
        element = (type === 'login') ? btnLogin : btnSignup;
    }

    if (type === 'login') {
        if (loginForm) loginForm.classList.remove('hidden');
        if (signupForm) signupForm.classList.add('hidden');
        
        // Đổi trạng thái active cho nút bấm
        if (btnLogin) btnLogin.className = "flex-1 py-2 text-sm font-medium rounded-md transition-colors bg-white shadow text-indigo-700";
        if (btnSignup) btnSignup.className = "flex-1 py-2 text-sm font-medium rounded-md transition-colors text-slate-500 hover:text-slate-700";
    } else {
        if (loginForm) loginForm.classList.add('hidden');
        if (signupForm) signupForm.classList.remove('hidden');
        
        // Đổi trạng thái active cho nút bấm
        if (btnSignup) btnSignup.className = "flex-1 py-2 text-sm font-medium rounded-md transition-colors bg-white shadow text-indigo-700";
        if (btnLogin) btnLogin.className = "flex-1 py-2 text-sm font-medium rounded-md transition-colors text-slate-500 hover:text-slate-700";
    }
}

// Giữ nguyên đoạn code khởi tạo form ban đầu của bạn
document.addEventListener('DOMContentLoaded', () => {
    const initialAuthForm = '<?= $lastAuthForm ?>';
    toggleAuth(initialAuthForm);
});
</script>