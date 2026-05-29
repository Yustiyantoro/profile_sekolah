<?php
// ============================================================
// PERBAIKAN: 02_db_connect.php
// ISU: Redefinisi konstanta (Warning) jika helper keamanan di-load
// FIX: Gunakan `defined()` check sebelum mendefinisikan konstanta DB.
// ============================================================

if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'sekolah_profil');

class Database {
    private mysqli $conn;
    private ?string $error = null;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->conn->connect_error) {
            die("Connection Failed: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query(string $sql, string $types = "", array $params = []): mysqli_stmt {
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Query Error: " . $this->conn->error);
        }

        if (!empty($types) && !empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            throw new Exception("Execute Error: " . $stmt->error);
        }

        return $stmt;
    }

    public function fetchOne(string $sql, string $types = "", array $params = []): ?array {
        $stmt = $this->query($sql, $types, $params);
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }

    public function fetchAll(string $sql, string $types = "", array $params = []): array {
        $stmt = $this->query($sql, $types, $params);
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }

    public function insert(string $sql, string $types = "", array $params = []): int {
        $stmt = $this->query($sql, $types, $params);
        $insert_id = $this->conn->insert_id;
        $stmt->close();
        return $insert_id;
    }

    public function update(string $sql, string $types = "", array $params = []): int {
        $stmt = $this->query($sql, $types, $params);
        $affected_rows = $this->conn->affected_rows;
        $stmt->close();
        return $affected_rows;
    }

    public function delete(string $sql, string $types = "", array $params = []): int {
        $stmt = $this->query($sql, $types, $params);
        $affected_rows = $this->conn->affected_rows;
        $stmt->close();
        return $affected_rows;
    }

    public function close(): void {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function escape(string $data): string {
        return $this->conn->real_escape_string($data);
    }

    public function execute(string $sql, string $types = "", array $params = []): bool {
        $stmt = $this->query($sql, $types, $params);
        $affected_rows = $stmt->affected_rows;
        $stmt->close();
        return $affected_rows > 0;
    }
}

function resolve_asset_path(string $filename): string {
    $safe_filename = basename($filename);
    if ($safe_filename === '') {
        return '';
    }

    $candidate_paths = [
        'uploads/' . $safe_filename,
        'assets/img/' . $safe_filename,
    ];

    foreach ($candidate_paths as $candidate) {
        if (is_file($candidate)) {
            return $candidate;
        }
    }

    return 'uploads/' . $safe_filename;
}

// Initialize Database
$db = new Database();
?>