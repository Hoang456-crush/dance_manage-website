<?php

/**
 * Custom session handler to store session data in a database table.
 */
class DatabaseSessionHandler implements SessionHandlerInterface {
    private PDO $pdo;
    private int $maxLifetime;

    /**
     * Constructor.
     * @param PDO $pdo The PDO database connection object.
     */
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        // Get the session garbage collection max lifetime from php.ini
        $this->maxLifetime = (int)ini_get('session.gc_maxlifetime');
    }

    /**
     * Open the session.
     * @param string $savePath The path where sessions are saved.
     * @param string $sessionName The name of the session.
     * @return bool True on success, false on failure.
     */
    public function open(string $savePath, string $sessionName): bool {
        return true;
    }

    /**
     * Close the session.
     * @return bool True on success, false on failure.
     */
    public function close(): bool {
        return true;
    }

    /**
     * Read session data.
     * @param string $sessionId The session ID.
     * @return string The session data, or an empty string if not found.
     */
    public function read(string $sessionId): string {
        // Fetch session data if it hasn't expired
        $stmt = $this->pdo->prepare("SELECT session_data FROM sessions WHERE session_id = :session_id AND last_activity > :last_activity");
        $stmt->execute([
            ':session_id' => $sessionId,
            ':last_activity' => time() - $this->maxLifetime
        ]);
        $data = $stmt->fetchColumn();
        return $data === false ? '' : $data;
    }

    /**
     * Write session data.
     * @param string $sessionId The session ID.
     * @param string $sessionData The session data to write.
     * @return bool True on success, false on failure.
     */
    public function write(string $sessionId, string $sessionData): bool {
        // Insert or update session data and update last activity timestamp
        $stmt = $this->pdo->prepare("REPLACE INTO sessions (session_id, session_data, last_activity) VALUES (:session_id, :session_data, :last_activity)");
        return $stmt->execute([
            ':session_id' => $sessionId,
            ':session_data' => $sessionData,
            ':last_activity' => time()
        ]);
    }

    /**
     * Destroy a session.
     * @param string $sessionId The session ID to destroy.
     * @return bool True on success, false on failure.
     */
    public function destroy(string $sessionId): bool {
        $stmt = $this->pdo->prepare("DELETE FROM sessions WHERE session_id = :session_id");
        return $stmt->execute([':session_id' => $sessionId]);
    }

    /**
     * Garbage collection. Deletes expired sessions.
     * @param int $maxLifetime The maximum lifetime of a session.
     * @return int The number of deleted sessions.
     */
    public function gc(int $maxLifetime): int {
        $stmt = $this->pdo->prepare("DELETE FROM sessions WHERE last_activity < :last_activity");
        $stmt->execute([':last_activity' => time() - $maxLifetime]);
        return $stmt->rowCount();
    }
}