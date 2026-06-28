<?php
// Require composer autoloader
$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die('Google API client is not installed. Please open your terminal, navigate to C:\xampp\htdocs\dance_group, and run: composer require google/apiclient');
}
require_once $autoloadPath;

// Initialize database connection and schema first
require_once __DIR__ . '/config/database.php';
$pdo = dbConnection();
initializeDatabase($pdo);

// Set custom session handler to store sessions in the database
require_once __DIR__ . '/config/session_handler.php';
$sessionHandler = new DatabaseSessionHandler($pdo);
session_set_save_handler($sessionHandler, true);
session_start(); // Start the session after setting the custom handler
require_once __DIR__ . '/config/google_client.php'; // Include the new Google Client initialization file

// Handle the callback from Google
if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token['access_token']);

    // Get user profile info from Google
    $google_oauth = new Google_Service_Oauth2($client);
    $google_account_info = $google_oauth->userinfo->get();
    $email = $google_account_info->email;
    $name = $google_account_info->name;
    $google_id = $google_account_info->id;

    // Check if user already exists
    $stmt = $pdo->prepare('SELECT id, google_id, status FROM users WHERE google_id = :google_id OR email = :email LIMIT 1');
    $stmt->execute([':google_id' => $google_id, ':email' => $email]);
    $user = $stmt->fetch();

    if ($user) {
        // User exists. If they didn't have a google_id before (e.g., signed up via form), link it now.
        if (empty($user['google_id'])) {
            $stmt_update = $pdo->prepare('UPDATE users SET google_id = :google_id WHERE id = :id');
            $stmt_update->execute([':google_id' => $google_id, ':id' => $user['id']]);
        }

        // Check user status before logging in
        if ($user['status'] === 'active') {
            $_SESSION['user_id'] = (int)$user['id'];
            header('Location: index.php?page=feed');
            exit;
        } else {
            $_SESSION['error_message'] = "Your account is not yet active. Please wait for a director's approval.";
            header('Location: index.php?page=login');
            exit;
        }
    } else {
        // Register new user dynamically
        $username = 'artist_' . substr($google_id, 0, 6);
        $stmt = $pdo->prepare('INSERT INTO users (username, password, name, email, google_id, role, age, style, level, attendance, status) VALUES (:username, NULL, :name, :email, :google_id, "artist", 0, "Unassigned", "Beginner", 100, "pending")');
        $stmt->execute([':username' => $username, ':name' => $name, ':email' => $email, ':google_id' => $google_id]);
        $_SESSION['success_message'] = "Your account has been created via Google and is now pending approval.";
        header('Location: index.php?page=login');
        exit;
    }
}
 else {
    // If no code is present, redirect to Google for authentication
    $authUrl = $client->createAuthUrl();
    header('Location: ' . filter_var($authUrl, FILTER_SANITIZE_URL));
    exit;
}