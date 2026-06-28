<?php

function fetchUsers(PDO $pdo): array
{
  $users = [];
  $statement = $pdo->query('SELECT id, username, password, name, email, role, status, age, style, level, attendance, avatar FROM users ORDER BY id ASC');
  foreach ($statement->fetchAll() as $row) {
    $row['injuries'] = [];
    $users[(int)$row['id']] = $row;
  }

  $injuries = $pdo->query('SELECT user_id, injury_date, description, cleared FROM injuries ORDER BY injury_date ASC, id ASC')->fetchAll();
  foreach ($injuries as $injury) {
    $userId = (int)$injury['user_id'];
    if (isset($users[$userId])) {
      $users[$userId]['injuries'][] = [
        'date' => $injury['injury_date'],
        'description' => $injury['description'],
        'cleared' => (bool)$injury['cleared'],
      ];
    }
  }

  return array_values($users);
}

function fetchActivities(PDO $pdo): array
{
  $activities = [];
  $statement = $pdo->query('SELECT id, author, role, content, image, created_at AS date FROM activities ORDER BY created_at DESC, id DESC');
  foreach ($statement->fetchAll() as $row) {
    $row['comments'] = [];
    $activities[(int)$row['id']] = $row;
  }

  $commentsStatement = $pdo->query('SELECT activity_id, author, role, content, image, created_at AS date FROM activity_comments ORDER BY created_at ASC, id ASC');
  foreach ($commentsStatement->fetchAll() as $comment) {
    $actId = (int)$comment['activity_id'];
    if (isset($activities[$actId])) {
      $activities[$actId]['comments'][] = $comment;
    }
  }

  return array_values($activities);
}

function fetchTeams(PDO $pdo): array
{
  $teams = [];
  $statement = $pdo->query('SELECT t.id, t.name, t.coach_id, u.name as coach_name FROM teams t JOIN users u ON t.coach_id = u.id ORDER BY t.name ASC');
  foreach ($statement->fetchAll() as $row) {
    $row['members'] = [];
    $teams[(int)$row['id']] = $row;
  }

  $membersStatement = $pdo->query('SELECT tm.team_id, tm.artist_id, u.name, u.avatar, u.style, u.level FROM team_members tm JOIN users u ON tm.artist_id = u.id');
  foreach ($membersStatement->fetchAll() as $member) {
    $teamId = (int)$member['team_id'];
    if (isset($teams[$teamId])) {
      $teams[$teamId]['members'][] = $member;
    }
  }

  return array_values($teams);
}

function fetchSchedules(PDO $pdo): array
{
  $statement = $pdo->query('
    SELECT s.id, s.date, s.activity, s.progress, s.status, s.artist_id, u.name as artist_name 
    FROM schedules s 
    LEFT JOIN users u ON s.artist_id = u.id 
    ORDER BY s.date ASC
  ');
  $schedules = [];
  foreach ($statement->fetchAll() as $row) {
    $row['applications'] = [];
    $schedules[(int)$row['id']] = $row;
  }
  
  $appStmt = $pdo->query('SELECT sa.id, sa.schedule_id, sa.artist_id, sa.status, u.name as artist_name FROM schedule_applications sa JOIN users u ON sa.artist_id = u.id');
  foreach ($appStmt->fetchAll() as $app) {
    $sId = (int)$app['schedule_id'];
    if (isset($schedules[$sId])) {
      $schedules[$sId]['applications'][] = $app;
    }
  }
  return array_values($schedules);
}

function findUserByUsername(PDO $pdo, string $username): ?array
{
  $statement = $pdo->prepare('SELECT id, username, password, name, email, role, status, age, style, level, attendance, avatar FROM users WHERE username = :username LIMIT 1');
  $statement->execute([':username' => $username]);
  $user = $statement->fetch();

  return $user ?: null;
}

function findUserById(PDO $pdo, int $userId): ?array
{
  
  $statement = $pdo->prepare('SELECT id, username, password, name, email, role, status, age, style, level, attendance, avatar FROM users WHERE id = :id LIMIT 1');
  $statement->execute([':id' => $userId]);
  $user = $statement->fetch();

  return $user ?: null;
}

function getCurrentUserId(): ?int
{
  return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function findUserByEmail(PDO $pdo, string $email): ?array
{
  $statement = $pdo->prepare('SELECT id, username, password, name, email, role, status, age, style, level, attendance, avatar FROM users WHERE email = :email LIMIT 1');
  $statement->execute([':email' => $email]);
  $user = $statement->fetch();

  return $user ?: null;
}

/**
 * Ensures a CSRF token exists in the session.
 */
function generateCsrfToken(): void
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

/**
 * Regenerates the CSRF token to prevent session fixation attacks.
 */
function regenerateCsrfToken(): void
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Validates a given CSRF token against the one in the session.
 * @param string $token The token from the form submission.
 * @return bool True if the token is valid, false otherwise.
 */
function validateCsrfToken(string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}