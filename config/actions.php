

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Helper function to validate password strength
function validatePassword(string $password): ?string
{
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    // Check for at least one special character.
    if (!preg_match('/[^a-zA-Z\d]/', $password)) {
        return 'Password must contain at least one special character.';
    }
    return null; // Password is valid
}

// Helper function for file uploads
function handleFileUpload(array $file, string $subDir = ''): ?string
{
    // Check for upload errors
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null; // No file uploaded or an error occurred
    }

    $uploadDir = dirname(__DIR__) . '/public/uploads/';
    if (!empty($subDir)) {
        $uploadDir .= $subDir . '/';
    }

    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Generate a unique filename to prevent collisions
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = time() . '_' . uniqid() . '.' . $extension;
    $targetPath = $uploadDir . $filename;

    // Basic file type validation (can be expanded for more security)
    // Layer 1: Strict Extension Whitelist
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($extension, $allowed_extensions)) {
        error_log("Invalid file extension uploaded: " . $extension);
        return null;
    }

    // Layer 2: MIME Type validation using file content (Magic Bytes)
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedMimeTypes)) {
        error_log("Invalid file type uploaded: " . $mimeType);
        error_log("MIME type mismatch. Extension: $extension, Actual MIME: " . $mimeType);
        return null;
    }

    // Basic file size validation (e.g., max 5MB)
    // Layer 3: File size validation (e.g., max 5MB)
    $maxFileSize = 5 * 1024 * 1024; // 5 MB
    if ($file['size'] > $maxFileSize) {
        error_log("File size too large: " . $file['size']);
        return null;
    }

    return move_uploaded_file($file['tmp_name'], $targetPath) ? 'public/uploads/' . (!empty($subDir) ? $subDir . '/' : '') . $filename : null;
    // Layer 4: Move the file and set secure, non-executable permissions
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        chmod($targetPath, 0644); // Set permissions to read/write for owner, read-only for others.
        return 'public/uploads/' . (!empty($subDir) ? $subDir . '/' : '') . $filename;
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  switch ($action) {
    case 'login':
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $user = findUserByUsername($pdo, $username);

    if (!$user || !password_verify($password, $user['password'])) {
      $_SESSION['error_message'] = 'Invalid username or password. Please try again.';
      header('Location: index.php');
      $_SESSION['last_auth_form'] = 'login';
      exit;
    } elseif ($user['status'] === 'pending') {
      $_SESSION['error_message'] = 'Your account is pending approval by a director.';
      header('Location: index.php');
      $_SESSION['last_auth_form'] = 'login';
      exit;
    } elseif ($user['status'] === 'rejected') {
      $_SESSION['error_message'] = 'Your account has been rejected. Please contact support.';
      header('Location: index.php');
      $_SESSION['last_auth_form'] = 'login';
      exit;
    } else {
      // Login successful
      $_SESSION['user_id'] = (int)$user['id'];
      regenerateCsrfToken(); // Prevent session fixation
      unset($_SESSION['last_auth_form']);
      header('Location: index.php?page=feed');
      exit;
    }
    break;

    case 'signup':
    $username = trim($_POST['username'] ?? ''); // Get raw input, default to empty string
    $email_raw = $_POST['email'] ?? '';
    $email = filter_var($email_raw, FILTER_VALIDATE_EMAIL); // Validate it
    $name = trim($_POST['name'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'artist';
    $age = (int)($_POST['age'] ?? 0);
    $style = trim($_POST['style'] ?? '');
    $level = $_POST['level'] ?? 'Beginner';

    if (empty($username) || empty($password) || empty($name) || empty($email_raw) || empty($style) || $age <= 0) {
        $_SESSION['error_message'] = 'Please fill in all required fields.';
        header('Location: index.php');
        $_SESSION['last_auth_form'] = 'signup';
        exit;
    }

    // Password strength validation
    $passwordError = validatePassword($password);
    if ($passwordError) {
        $_SESSION['error_message'] = $passwordError;
        header('Location: index.php');
        $_SESSION['last_auth_form'] = 'signup';
        exit;
    }

    // Server-side age validation to match HTML min/max
    if ($age < 7 || $age > 70) {
        $_SESSION['error_message'] = 'Age must be between 7 and 70.';
        header('Location: index.php');
        $_SESSION['last_auth_form'] = 'signup';
        exit;
    }
    if (!in_array($role, ['artist', 'coach'])) {
        $_SESSION['error_message'] = 'Invalid role selected.';
        header('Location: index.php');
        $_SESSION['last_auth_form'] = 'signup';
        exit;
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced', 'Expert', 'Master'])) {
        $_SESSION['error_message'] = 'Invalid skill level selected.';
        header('Location: index.php');
        $_SESSION['last_auth_form'] = 'signup';
        exit;
    }

    if (findUserByUsername($pdo, $username)) {
        $_SESSION['error_message'] = 'Username already exists. Please choose another.';
        header('Location: index.php');
        $_SESSION['last_auth_form'] = 'signup';
        exit;
    }

    // Explicitly check if email is valid after filter_var
    if (!$email) { // $email will be false if filter_var failed
        $_SESSION['error_message'] = 'Invalid email address format provided.';
        header('Location: index.php');
        $_SESSION['last_auth_form'] = 'signup';
        exit;
    } elseif (findUserByEmail($pdo, $email)) { // Now $email is guaranteed to be a valid string
      $_SESSION['error_message'] = 'Email address already registered. Please use another.';
      $_SESSION['last_auth_form'] = 'signup';
      header('Location: index.php');
      exit;
    } else {
      $statement = $pdo->prepare('INSERT INTO users (username, password, name, email, role, age, style, level, attendance, status) VALUES (:username, :password, :name, :email, :role, :age, :style, :level, :attendance, "pending")');
      $statement->execute([
        ':username' => $username,
        ':password' => password_hash($password, PASSWORD_DEFAULT),
        ':name' => $name,
        ':email' => $email,
        ':role' => $role,
        ':age' => $age,
        ':style' => $style,
        ':level' => $level,
        ':attendance' => 100, // Default attendance
      ]);
      $newUserId = $pdo->lastInsertId();

      $_SESSION['success_message'] = "Account created successfully! Your account is now pending approval by a director.";
      $_SESSION['last_auth_form'] = 'login'; // Show login form after signup
      header('Location: index.php');
      exit;
    }
    break;

    case 'logout':
    unset($_SESSION['user_id']);
    unset($_SESSION['csrf_token']);
    unset($_SESSION['last_auth_form']);
    header('Location: index.php');
    exit;
    break;

    case 'post_activity':
    $currentUserId = getCurrentUserId();
    if ($currentUserId !== null) {
      $currentUser = findUserById($pdo, $currentUserId);
      if ($currentUser) {
        $imagePath = handleFileUpload($_FILES['image'], 'activities');
        $statement = $pdo->prepare('INSERT INTO activities (author, role, content, image, created_at) VALUES (:author, :role, :content, :image, :created_at)');
        $statement->execute([
          ':author' => $currentUser['name'],
          ':role' => $currentUser['role'],
          ':content' => trim($_POST['content'] ?? ''),
          ':image' => $imagePath,
          ':created_at' => date('Y-m-d H:i:s'),
        ]);
        $_SESSION['success_message'] = 'Activity posted successfully!';
      }
    }

    header('Location: index.php?page=feed');
    exit;
    break;

    case 'upload_avatar':
    $currentUserId = getCurrentUserId();
    if ($currentUserId !== null && isset($_FILES['avatar'])) {
      $avatarPath = handleFileUpload($_FILES['avatar'], 'avatars');
      if ($avatarPath) {
        $statement = $pdo->prepare('UPDATE users SET avatar = :avatar WHERE id = :id');
        $statement->execute([':avatar' => $avatarPath, ':id' => $currentUserId]);
        $_SESSION['success_message'] = 'Avatar updated successfully!';
      } else {
        $_SESSION['error_message'] = 'Failed to upload avatar. Please ensure it\'s a valid image (JPG, PNG, GIF, WEBP) and under 5MB.';
      }
    }

    header('Location: index.php?page=profile');
    exit;
    break;

    case 'update_profile':
        $currentUserId = getCurrentUserId();
        if (!$currentUserId) {
            $_SESSION['error_message'] = 'You must be logged in to update your profile.';
            header('Location: index.php?page=profile');
            exit;
        }

        // Sanitize and validate input
        $name = trim($_POST['name'] ?? '');
        $email_raw = $_POST['email'] ?? '';
        $email = filter_var($email_raw, FILTER_VALIDATE_EMAIL);
        $age = filter_var($_POST['age'] ?? 0, FILTER_VALIDATE_INT);
        $style = trim($_POST['style'] ?? '');
        $level = $_POST['level'] ?? 'Beginner';

        // Basic validation
        if (empty($name) || empty($email_raw) || empty($style) || $age === false || $age <= 0) {
            $_SESSION['error_message'] = 'Please fill in all required fields with valid data.';
            header('Location: index.php?page=profile');
            exit;
        }
        
        // More specific validation
        if ($age < 7 || $age > 70) {
            $_SESSION['error_message'] = 'Age must be between 7 and 70.';
            header('Location: index.php?page=profile');
            exit;
        }

        if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced', 'Expert', 'Master'])) {
            $_SESSION['error_message'] = 'Invalid skill level selected.';
            header('Location: index.php?page=profile');
            exit;
        }

        if (!$email) {
            $_SESSION['error_message'] = 'Invalid email address format provided.';
            header('Location: index.php?page=profile');
            exit;
        }

        // Check if email is already taken by another user
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
        $stmt->execute([':email' => $email, ':id' => $currentUserId]);
        if ($stmt->fetch()) {
            $_SESSION['error_message'] = 'This email address is already in use by another account.';
            header('Location: index.php?page=profile');
            exit;
        }

        // Update user in the database
        $stmt_update = $pdo->prepare(
            'UPDATE users SET name = :name, email = :email, age = :age, style = :style, level = :level WHERE id = :id'
        );
        $stmt_update->execute([
            ':name' => $name,
            ':email' => $email,
            ':age' => $age,
            ':style' => $style,
            ':level' => $level,
            ':id' => $currentUserId
        ]);

        $_SESSION['success_message'] = 'Your profile has been updated successfully!';
        header('Location: index.php?page=profile');
        exit;
        break;

    case 'change_password':
        $currentUserId = getCurrentUserId();
        if (!$currentUserId) {
            $_SESSION['error_message'] = 'You must be logged in to change your password.';
            header('Location: index.php?page=profile');
            exit;
        }

        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($new_password) || empty($confirm_password)) {
            $_SESSION['error_message'] = 'New password fields cannot be empty.';
            header('Location: index.php?page=profile');
            exit;
        }

        if ($new_password !== $confirm_password) {
            $_SESSION['error_message'] = 'New password and confirmation do not match.';
            header('Location: index.php?page=profile');
            exit;
        }

        // Password strength validation for the new password
        $passwordError = validatePassword($new_password);
        if ($passwordError) {
            $_SESSION['error_message'] = $passwordError;
            header('Location: index.php?page=profile');
            exit;
        }

        // Get current user's data, including password hash
        $user = findUserById($pdo, $currentUserId);

        // If user has a password set, we must verify the current one.
        // If they signed up with Google, they might not have a password.
        if (!empty($user['password'])) {
            if (empty($current_password) || !password_verify($current_password, $user['password'])) {
                $_SESSION['error_message'] = 'Your current password is not correct.';
                header('Location: index.php?page=profile');
                exit;
            }
        }

        // Hash the new password and update it
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
        $stmt->execute([
            ':password' => $new_password_hash,
            ':id' => $currentUserId
        ]);

        $_SESSION['success_message'] = 'Your password has been changed successfully.';
        header('Location: index.php?page=profile');
        exit;
        break;

    case 'mark_attendance':
    $targetId = filter_var($_POST['target_id'] ?? 0, FILTER_VALIDATE_INT);
    $present = ($_POST['present'] ?? '0') === '1';
    $modifier = $present ? 1 : -2;

    if (!$targetId) {
        $_SESSION['error_message'] = 'Invalid user ID for attendance.';
        header('Location: index.php?page=attendance');
        exit;
    }

    $statement = $pdo->prepare('UPDATE users SET attendance = GREATEST(0, LEAST(100, attendance + :modifier)) WHERE id = :id');
    $statement->execute([
      ':modifier' => $modifier,
      ':id' => $targetId,
    ]);
    $_SESSION['success_message'] = 'Attendance marked successfully!';

    header('Location: index.php?page=attendance');
    exit;
    break;

    case 'add_injury':
    $targetId = filter_var($_POST['target_id'] ?? 0, FILTER_VALIDATE_INT);
    $description = trim($_POST['description'] ?? '');

    if (!$targetId || empty($description)) {
        $_SESSION['error_message'] = 'Invalid user ID or empty description for injury.';
        header('Location: index.php?page=injuries');
        exit;
    }

    $statement = $pdo->prepare('INSERT INTO injuries (user_id, injury_date, description, cleared) VALUES (:user_id, CURDATE(), :description, 0)');
    $statement->execute([
      ':user_id' => $targetId,
      ':description' => $description,
    ]);
    $_SESSION['success_message'] = 'Injury added successfully!';

    header('Location: index.php?page=injuries');
    exit;
    break;

    case 'post_comment':
    $currentUserId = getCurrentUserId();
    $activityId = filter_var($_POST['activity_id'] ?? 0, FILTER_VALIDATE_INT);
    $content = trim($_POST['content'] ?? '');

    if ($currentUserId !== null && $activityId > 0 && $content !== '') {
      $currentUser = findUserById($pdo, $currentUserId);
      if ($currentUser) {
        $imagePath = handleFileUpload($_FILES['image'], 'comments');
        $statement = $pdo->prepare('INSERT INTO activity_comments (activity_id, user_id, author, role, content, image, created_at) VALUES (:activity_id, :user_id, :author, :role, :content, :image, :created_at)');
        $statement->execute([
          ':activity_id' => $activityId,
          ':user_id' => $currentUserId,
          ':author' => $currentUser['name'],
          ':role' => $currentUser['role'],
          ':content' => $content,
          ':image' => $imagePath,
          ':created_at' => date('Y-m-d H:i:s'),
        ]);
        $_SESSION['success_message'] = 'Comment posted successfully!';
      }
    }

    header('Location: index.php?page=feed');
    exit;
    break;

    case 'delete_comment':
    $currentUserId = getCurrentUserId();
    $commentId = filter_var($_POST['comment_id'] ?? 0, FILTER_VALIDATE_INT);

    if ($currentUserId && $commentId > 0) {
        // The WHERE clause with user_id is a security measure to ensure a user can only delete their own comments.
        $statement = $pdo->prepare('DELETE FROM activity_comments WHERE id = :id AND user_id = :user_id');
        $statement->execute([
            ':id' => $commentId,
            ':user_id' => $currentUserId
        ]);

        if ($statement->rowCount() > 0) {
            $_SESSION['success_message'] = 'Comment deleted successfully.';
        } else {
            $_SESSION['error_message'] = 'Could not delete comment. You may not have permission or it was already removed.';
        }
    } else {
        $_SESSION['error_message'] = 'Invalid request to delete comment.';
    }
    header('Location: index.php?page=feed');
    exit;
    break;

    case 'create_team':
    if (!$current_user || !in_array($current_user['role'], ['director', 'coach'])) {
        $_SESSION['error_message'] = 'You are not authorized to create teams.';
        header('Location: index.php?page=teams');
        exit;
    }
    $currentUserId = getCurrentUserId();
    $name = trim($_POST['name'] ?? '');
    $artistIds = $_POST['artist_ids'] ?? [];

    if ($currentUserId && $name !== '') {
        $statement = $pdo->prepare('INSERT INTO teams (name, coach_id) VALUES (:name, :coach_id)');
        $statement->execute([':name' => $name, ':coach_id' => $currentUserId]);
        $teamId = $pdo->lastInsertId();

        if (!empty($artistIds) && is_array($artistIds)) {
            $memberStatement = $pdo->prepare('INSERT IGNORE INTO team_members (team_id, artist_id) VALUES (:team_id, :artist_id)');
            foreach ($artistIds as $aId) {
                $artistId = filter_var($aId, FILTER_VALIDATE_INT);
                if ($artistId) {
                    $memberStatement->execute([':team_id' => $teamId, ':artist_id' => $artistId]);
                }
            }
        }
        $_SESSION['success_message'] = 'Team created successfully!';
    } else {
        $_SESSION['error_message'] = 'Team name cannot be empty.';
    }
    header('Location: index.php?page=teams');
    exit;
    break;

    case 'create_schedule':
    if (!$current_user || !in_array($current_user['role'], ['director', 'coach'])) {
        $_SESSION['error_message'] = 'You are not authorized to create schedules.';
        header('Location: index.php?page=attendance');
        exit;
    }
    $date = $_POST['date'] ?? '';
    $activity = trim($_POST['activity'] ?? '');
    // Use FILTER_NULL_ON_FAILURE to correctly handle the "-- Entire Group --" option (empty value).
    // This converts an empty string or invalid integer to NULL, satisfying the database schema.
    $artist_id = filter_var($_POST['artist_id'] ?? null, FILTER_VALIDATE_INT, ['flags' => FILTER_NULL_ON_FAILURE]);
    
    if (!empty($date) && !empty($activity)) {
        $statement = $pdo->prepare('INSERT INTO schedules (date, activity, artist_id, progress, status) VALUES (:date, :activity, :artist_id, 0, "Scheduled")');
        $statement->execute([
            ':date' => $date,
            ':activity' => $activity,
            ':artist_id' => $artist_id
        ]);
        $_SESSION['success_message'] = 'Schedule created successfully!';
    } else {
        $_SESSION['error_message'] = 'Date and activity are required to create a schedule.';
    }
    header('Location: index.php?page=attendance');
    exit;
    break;

    case 'update_schedule':
    if (!$current_user || !in_array($current_user['role'], ['director', 'coach'])) {
        $_SESSION['error_message'] = 'You are not authorized to update schedules.';
        header('Location: index.php?page=attendance');
        exit;
    }
    $schedule_id = filter_var($_POST['schedule_id'] ?? 0, FILTER_VALIDATE_INT);
    
    // Sanitize and validate progress to be within the 0-100 range.
    $progress = filter_var($_POST['progress'] ?? 0, FILTER_VALIDATE_INT);
    if ($progress === false || $progress < 0 || $progress > 100) {
        $progress = 0; // Default to 0 on invalid input.
    }

    // Sanitize status to ensure it's one of the allowed ENUM values.
    $status = $_POST['status'] ?? 'Scheduled';
    if (!in_array($status, ['Scheduled', 'In Progress', 'Completed'])) {
        $status = 'Scheduled';
    }

    if ($schedule_id > 0) {
        $statement = $pdo->prepare('UPDATE schedules SET progress = :progress, status = :status WHERE id = :id');
        $statement->execute([
            ':progress' => $progress,
            ':status' => $status,
            ':id' => $schedule_id
        ]);
        $_SESSION['success_message'] = 'Schedule updated successfully!';
    } else {
        $_SESSION['error_message'] = 'Invalid schedule ID provided.';
    }
    header('Location: index.php?page=attendance');
    exit;
    break;

    case 'apply_schedule':
    $currentUserId = getCurrentUserId();
    $schedule_id = filter_var($_POST['schedule_id'] ?? 0, FILTER_VALIDATE_INT);
    if (!$currentUserId) {
        $_SESSION['error_message'] = 'You must be logged in to apply for a schedule.';
        header('Location: index.php');
        exit;
    }
    if ($currentUserId && $schedule_id > 0) {
        $statement = $pdo->prepare('INSERT IGNORE INTO schedule_applications (schedule_id, artist_id, status) VALUES (:schedule_id, :artist_id, "pending")');
        $statement->execute([
            ':schedule_id' => $schedule_id,
            ':artist_id' => $currentUserId
        ]);
        $_SESSION['success_message'] = 'Application submitted successfully!';
    } else {
        $_SESSION['error_message'] = 'Invalid schedule ID.';
    }
    header('Location: index.php?page=attendance');
    exit;
    break;

    case 'handle_application':
    if (!$current_user || !in_array($current_user['role'], ['director', 'coach'])) {
        $_SESSION['error_message'] = 'You are not authorized to handle applications.';
        header('Location: index.php?page=attendance');
        exit;
    }
    $application_id = filter_var($_POST['application_id'] ?? 0, FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? 'rejected';
    
    if ($application_id > 0 && in_array($status, ['accepted', 'rejected'])) {
        $statement = $pdo->prepare('UPDATE schedule_applications SET status = :status WHERE id = :id');
        $statement->execute([
            ':status' => $status,
            ':id' => $application_id
        ]);
        $_SESSION['success_message'] = 'Application status updated!';
    } else {
        $_SESSION['error_message'] = 'Invalid application ID or status.';
    }
    header('Location: index.php?page=attendance');
    exit;
    break;

    case 'withdraw_application':
    $currentUserId = getCurrentUserId();
    $application_id = filter_var($_POST['application_id'] ?? 0, FILTER_VALIDATE_INT);
    if (!$currentUserId) {
        $_SESSION['error_message'] = 'You must be logged in to withdraw an application.';
        header('Location: index.php');
        exit;
    }
    if ($currentUserId && $application_id > 0) {
        $statement = $pdo->prepare('DELETE FROM schedule_applications WHERE id = :id AND artist_id = :artist_id AND status = "pending"');
        $statement->execute([
            ':id' => $application_id,
            ':artist_id' => $currentUserId
        ]);
        $_SESSION['success_message'] = 'Application withdrawn.';
    } else {
        $_SESSION['error_message'] = 'Invalid application ID.';
    }
    header('Location: index.php?page=attendance');
    exit;
    break;

    case 'approve_user':
    if ($current_user && $current_user['role'] === 'director') {
        $user_id = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
        if ($user_id) {
            $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = :id");
            $stmt->execute([':id' => $user_id]);
            $_SESSION['success_message'] = 'User approved successfully!';
        } else {
            $_SESSION['error_message'] = 'Invalid user ID.';
        }
    } else {
        $_SESSION['error_message'] = 'You are not authorized to approve users.';
    }
    header('Location: index.php?page=authorization');
    exit;
    break;

    case 'reject_user':
    if ($current_user && $current_user['role'] === 'director') {
        $user_id = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
        if ($user_id) {
            // Instead of deleting, we set status to 'rejected' for clarity
            $stmt = $pdo->prepare("UPDATE users SET status = 'rejected' WHERE id = :id");
            $stmt->execute([':id' => $user_id]);
            $_SESSION['success_message'] = 'User rejected successfully!';
        } else {
            $_SESSION['error_message'] = 'Invalid user ID.';
        }
    } else {
        $_SESSION['error_message'] = 'You are not authorized to reject users.';
    }
    header('Location: index.php?page=authorization');
    exit;
    break;

    default:
        // Handle unknown actions or log them
        error_log("Unknown action received: " . $action);
        $_SESSION['error_message'] = 'An unknown action was requested.';
        header('Location: index.php');
        exit;
  }
}