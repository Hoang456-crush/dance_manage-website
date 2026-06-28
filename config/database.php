<?php

// Google OAuth Configuration (Replace with your actual credentials)
define('GOOGLE_CLIENT_ID', '837386085278-uuc83vrc8bhgcup5qfnot6jtf48j6sro.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('GOOGLE_REDIRECT_URI', 'http://localhost/dance_group/google_auth.php'); // Ensure this matches your Google Console redirect URI

// Database connection function
function dbConnection(): PDO
{
  static $pdo = null;

  if ($pdo instanceof PDO) {
    return $pdo;
  }

  $host = 'localhost'; // Host mặc định của XAMPP MySQL (MariaDB)
  $dbName = 'dance_group'; // Tên cơ sở dữ liệu trong MariaDB
  $username = 'root'; // Tên người dùng mặc định của XAMPP MySQL (MariaDB)
  $password = ''; // Mật khẩu mặc định của XAMPP MySQL (MariaDB) (thường là trống)
  $dsn = "mysql:host={$host};dbname={$dbName};charset=utf8mb4";

  try {
    $serverPdo = new PDO("mysql:host={$host};charset=utf8mb4", $username, $password, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO($dsn, $username, $password, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]);
  } catch (PDOException $exception) {
    http_response_code(500);
    die('Database connection failed. Create the dance_group database in XAMPP and verify the credentials in index.php.');
  }

  return $pdo;
}

function initializeDatabase(PDO $pdo): void
{
  $pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    google_id VARCHAR(255) NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    role ENUM('director', 'coach', 'artist') NOT NULL,
    status ENUM('pending', 'active', 'rejected') NOT NULL DEFAULT 'active',
    age INT NOT NULL,
    style VARCHAR(255) NOT NULL,
    level VARCHAR(50) NOT NULL,
    attendance INT NOT NULL DEFAULT 100,
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  // --- Robust Schema Migration ---
  // Check for existing columns to ensure backward compatibility for older database schemas.
  $stmt = $pdo->query("SHOW COLUMNS FROM users");
  $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
  $existingColumns = array_map('strtolower', $columns);

  // Add 'email' column if it doesn't exist
  if (!in_array('email', $existingColumns)) {
      // Add the column as nullable first to avoid default value conflicts on existing rows.
      $pdo->exec("ALTER TABLE users ADD COLUMN email VARCHAR(255) NULL AFTER password");
      // Populate existing rows with a unique placeholder email to satisfy the NOT NULL and UNIQUE constraints.
      $pdo->exec("UPDATE users SET email = CONCAT('user', id, '@placeholder.email') WHERE email IS NULL OR email = ''");
      // Now, modify the column to be NOT NULL and add the UNIQUE constraint.
      $pdo->exec("ALTER TABLE users MODIFY COLUMN email VARCHAR(255) NOT NULL UNIQUE");
  }
  // Add 'google_id' column if it doesn't exist
  if (!in_array('google_id', $existingColumns)) {
      $pdo->exec("ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL UNIQUE AFTER email");
  }

  // Table for database-backed sessions
  $pdo->exec("CREATE TABLE IF NOT EXISTS sessions (
    session_id VARCHAR(255) PRIMARY KEY,
    session_data MEDIUMTEXT NOT NULL,
    last_activity INT UNSIGNED NOT NULL
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS activities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(255) NOT NULL,
    role ENUM('director', 'coach', 'artist') NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  try { $pdo->exec("ALTER TABLE activities ADD COLUMN image VARCHAR(255) DEFAULT NULL"); } catch (Exception $e) {}
  try { $pdo->exec("ALTER TABLE activity_comments ADD COLUMN image VARCHAR(255) DEFAULT NULL"); } catch (Exception $e) {}

  try { $pdo->exec("ALTER TABLE schedules ADD COLUMN artist_id INT UNSIGNED DEFAULT NULL"); } catch (Exception $e) {}
  try { $pdo->exec("ALTER TABLE schedules ADD CONSTRAINT fk_schedules_artist FOREIGN KEY (artist_id) REFERENCES users(id) ON DELETE CASCADE"); } catch (Exception $e) {}

  $pdo->exec("CREATE TABLE IF NOT EXISTS injuries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    injury_date DATE NOT NULL,
    description TEXT NOT NULL,
    cleared TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_injuries_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS activity_comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    author VARCHAR(255) NOT NULL,
    role ENUM('director', 'coach', 'artist') NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_activity_comments_activity FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
    CONSTRAINT fk_activity_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS teams (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    coach_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_teams_coach FOREIGN KEY (coach_id) REFERENCES users(id) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS team_members (
    team_id INT UNSIGNED NOT NULL,
    artist_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (team_id, artist_id),
    CONSTRAINT fk_team_members_team FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    CONSTRAINT fk_team_members_artist FOREIGN KEY (artist_id) REFERENCES users(id) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS schedules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    artist_id INT UNSIGNED DEFAULT NULL,
    date DATE NOT NULL,
    activity VARCHAR(255) NOT NULL,
    progress INT NOT NULL DEFAULT 0,
    status ENUM('Scheduled', 'In Progress', 'Completed') NOT NULL DEFAULT 'Scheduled',
    CONSTRAINT fk_schedules_artist FOREIGN KEY (artist_id) REFERENCES users(id) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS schedule_applications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    schedule_id INT UNSIGNED NOT NULL,
    artist_id INT UNSIGNED NOT NULL,
    status ENUM('pending', 'accepted', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sa_schedule FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE CASCADE,
    CONSTRAINT fk_sa_artist FOREIGN KEY (artist_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (schedule_id, artist_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
  if ($count > 0) {
    return;
  }

  $pdo->beginTransaction();

  $demoUsers = [
    ['username' => 'director_sarah', 'password' => 'password123', 'name' => 'Sarah Jenkins', 'email' => 'director@example.com', 'role' => 'director', 'age' => 45, 'style' => 'Contemporary', 'level' => 'Master', 'attendance' => 98],
    ['username' => 'coach_mike', 'password' => 'password123', 'name' => 'Mike Chen', 'email' => 'coach@example.com', 'role' => 'coach', 'age' => 32, 'style' => 'Hip Hop', 'level' => 'Expert', 'attendance' => 100],
    ['username' => 'artist_lily', 'password' => 'password123', 'name' => 'Lily Adams', 'email' => 'lily@example.com', 'role' => 'artist', 'age' => 12, 'style' => 'Ballet', 'level' => 'Intermediate', 'attendance' => 85],
    ['username' => 'artist_tom', 'password' => 'password123', 'name' => 'Tom Hardy', 'email' => 'tom@example.com', 'role' => 'artist', 'age' => 28, 'style' => 'Jazz', 'level' => 'Advanced', 'attendance' => 92],
    ['username' => 'artist_emma', 'password' => 'password123', 'name' => 'Emma Watson', 'email' => 'emma@example.com', 'role' => 'artist', 'age' => 8, 'style' => 'Tap', 'level' => 'Beginner', 'attendance' => 100],
  ];

  $userIds = [];
  $userStatement = $pdo->prepare('INSERT INTO users (username, password, name, email, role, age, style, level, attendance) VALUES (:username, :password, :name, :email, :role, :age, :style, :level, :attendance)');
  foreach ($demoUsers as $demoUser) {
    $userStatement->execute([
      ':username' => $demoUser['username'],
      ':password' => password_hash($demoUser['password'], PASSWORD_DEFAULT),
      ':name' => $demoUser['name'],
      ':email' => $demoUser['email'],
      ':role' => $demoUser['role'],
      ':age' => $demoUser['age'],
      ':style' => $demoUser['style'],
      ':level' => $demoUser['level'],
      ':attendance' => $demoUser['attendance'],
    ]);

    $userIds[$demoUser['username']] = (int)$pdo->lastInsertId();
  }

  $activityIds = [];
  $activityStatement = $pdo->prepare('INSERT INTO activities (author, role, content, created_at) VALUES (:author, :role, :content, :created_at)');
  foreach ([
    ['author' => 'Sarah Jenkins', 'role' => 'director', 'content' => 'Great rehearsal today everyone! Remember to practice the finale sequence for the spring showcase.', 'created_at' => '2023-11-10 14:00:00'],
    ['author' => 'Mike Chen', 'role' => 'coach', 'content' => 'Hip Hop fundamentals class is moved to Studio B tomorrow due to floor maintenance.', 'created_at' => '2023-11-09 09:30:00'],
  ] as $activity) {
    $activityStatement->execute([
      ':author' => $activity['author'],
      ':role' => $activity['role'],
      ':content' => $activity['content'],
      ':created_at' => $activity['created_at'],
    ]);
    $activityIds[] = (int)$pdo->lastInsertId();
  }

  $commentStatement = $pdo->prepare('INSERT INTO activity_comments (activity_id, user_id, author, role, content, created_at) VALUES (:activity_id, :user_id, :author, :role, :content, :created_at)');
  if (!empty($activityIds)) {
    $commentStatement->execute([
      ':activity_id' => $activityIds[0],
      ':user_id' => $userIds['artist_lily'] ?? 3,
      ':author' => 'Lily Adams',
      ':role' => 'artist',
      ':content' => 'Will do! Thanks Sarah!',
      ':created_at' => '2023-11-10 14:30:00'
    ]);
  }

  $injuryStatement = $pdo->prepare('INSERT INTO injuries (user_id, injury_date, description, cleared) VALUES (:user_id, :injury_date, :description, :cleared)');
  $injuryStatement->execute([
    ':user_id' => $userIds['artist_lily'],
    ':injury_date' => '2023-10-15',
    ':description' => 'Sprained ankle',
    ':cleared' => 1,
  ]);
  $injuryStatement->execute([
    ':user_id' => $userIds['artist_tom'],
    ':injury_date' => '2023-11-02',
    ':description' => 'Pulled hamstring',
    ':cleared' => 0,
  ]);

  $scheduleStatement = $pdo->prepare('INSERT INTO schedules (date, activity, progress, status) VALUES (:date, :activity, :progress, :status)');
  $scheduleStatement->execute([
      ':date' => date('Y-m-d'),
      ':activity' => 'Choreography Review',
      ':progress' => 75,
      ':status' => 'In Progress'
  ]);
  $scheduleStatement->execute([
      ':date' => date('Y-m-d', strtotime('+1 day')),
      ':activity' => 'Conditioning & Flexibility',
      ':progress' => 0,
      ':status' => 'Scheduled'
  ]);

  $pdo->commit();
}