<?php
// ============================================================
// PERBAIKAN: admin/09_admin_proses.php
// ISU: Tidak ada validasi CSRF token pada API CRUD (Kerentanan CSRF Tinggi)
// FIX: Hubungkan ke 18_security_helper.php, lakukan validasi CSRF
//      pada setiap request POST (add, update, delete) sebelum memproses CRUD.
//      Serta penambahan action delete_pesan untuk manajemen Inbox.
// ============================================================

session_start();
ob_start();
ini_set('display_errors', 0);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// 1. CHECK AUTHENTICATION
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

require_once '../02_db_connect.php';
require_once '../helpers/18_security_helper.php';

// 2. CHECK CSRF TOKEN UNTUK REQUEST YANG MENGUBAH DATA (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verify_csrf_token($csrf_token)) {
        http_response_code(403);
        die(json_encode(['success' => false, 'message' => 'Keamanan CSRF gagal. Silakan muat ulang halaman.']));
    }
}

class BeritaManager {
    private Database $db;
    private array $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
    private int $max_size = 5242880; // 5MB
    private string $upload_dir = '../uploads/';

    public function __construct(Database $db) {
        $this->db = $db;
        if (!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }

    public function add(array $data, ?array $file = null): array {
        try {
            $filename = null;

            if ($file) {
                $filename = $this->uploadImage($file);
            }

            $insert_id = $this->db->insert(
                "INSERT INTO berita (judul, kategori, konten, gambar) VALUES (?, ?, ?, ?)",
                "ssss",
                [
                    $data['judul'],
                    $data['kategori'],
                    $data['konten'],
                    $filename
                ]
            );

            // Log activity
            log_activity('ADD_BERITA', "Berita ID $insert_id created.");

            return [
                'success' => true,
                'message' => 'Berita berhasil ditambahkan',
                'id' => $insert_id
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    public function update(int $id, array $data, ?array $file = null): array {
        try {
            $berita = $this->db->fetchOne("SELECT * FROM berita WHERE id = ?", "i", [$id]);
            
            if (!$berita) {
                return ['success' => false, 'message' => 'Berita tidak ditemukan'];
            }

            $filename = $berita['gambar'];

            if ($file) {
                $existing_image = basename((string) $berita['gambar']);
                if ($existing_image && file_exists($this->upload_dir . $existing_image)) {
                    unlink($this->upload_dir . $existing_image);
                }
                $filename = $this->uploadImage($file);
            }

            $this->db->update(
                "UPDATE berita SET judul = ?, kategori = ?, konten = ?, gambar = ? WHERE id = ?",
                "ssssi",
                [
                    $data['judul'],
                    $data['kategori'],
                    $data['konten'],
                    $filename,
                    $id
                ]
            );

            // Log activity
            log_activity('UPDATE_BERITA', "Berita ID $id updated.");

            return [
                'success' => true,
                'message' => 'Berita berhasil diperbarui'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    public function delete(int $id): array {
        try {
            $berita = $this->db->fetchOne("SELECT * FROM berita WHERE id = ?", "i", [$id]);
            
            if (!$berita) {
                return ['success' => false, 'message' => 'Berita tidak ditemukan'];
            }

            $existing_image = basename((string) $berita['gambar']);
            if ($existing_image && file_exists($this->upload_dir . $existing_image)) {
                unlink($this->upload_dir . $existing_image);
            }

            $this->db->delete("DELETE FROM berita WHERE id = ?", "i", [$id]);

            // Log activity
            log_activity('DELETE_BERITA', "Berita ID $id deleted.");

            return [
                'success' => true,
                'message' => 'Berita berhasil dihapus'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    public function getAll(?int $limit = null, int $offset = 0): array {
        $query = "SELECT * FROM berita ORDER BY tanggal_post DESC";
        
        if ($limit) {
            $query .= " LIMIT ? OFFSET ?";
            return $this->db->fetchAll($query, "ii", [$limit, $offset]);
        }

        return $this->db->fetchAll($query);
    }

    public function getById(int $id): ?array {
        return $this->db->fetchOne("SELECT * FROM berita WHERE id = ?", "i", [$id]);
    }

    private function uploadImage(array $file): string {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            throw new Exception('File tidak ditemukan');
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new Exception('Upload file tidak valid');
        }

        // Validasi tipe file asli secara aman
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $this->allowed_types)) {
            throw new Exception('Tipe file tidak diizinkan. Hanya JPG, PNG, WebP');
        }

        if ($file['size'] > $this->max_size) {
            throw new Exception('Ukuran file terlalu besar. Maksimal 5MB');
        }

        $filename = uniqid(time() . '_') . '.' . $this->getFileExtension($file['name']);
        $filepath = $this->upload_dir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new Exception('Gagal mengunggah file');
        }

        chmod($filepath, 0644);
        return $filename;
    }

    private function getFileExtension(string $filename): string {
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        return strtolower($ext);
    }
}

// Handle Requests
header('Content-Type: application/json');

try {
    $action = $_GET['action'] ?? $_POST['action'] ?? '';
    $manager = new BeritaManager($db);
    $response = ['success' => false, 'message' => 'Action tidak valid'];

    switch ($action) {
        case 'add':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = [
                    'judul' => sanitize_input($_POST['judul'] ?? ''),
                    'kategori' => sanitize_input($_POST['kategori'] ?? ''),
                    'konten' => sanitize_input($_POST['konten'] ?? '')
                ];

                $file = isset($_FILES['gambar']) && !empty($_FILES['gambar']['name']) ? $_FILES['gambar'] : null;
                $response = $manager->add($data, $file);
            }
            break;

        case 'update':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id = (int)($_POST['id'] ?? 0);
                $data = [
                    'judul' => sanitize_input($_POST['judul'] ?? ''),
                    'kategori' => sanitize_input($_POST['kategori'] ?? ''),
                    'konten' => sanitize_input($_POST['konten'] ?? '')
                ];

                $file = isset($_FILES['gambar']) && !empty($_FILES['gambar']['name']) ? $_FILES['gambar'] : null;
                $response = $manager->update($id, $data, $file);
            }
            break;

        case 'delete':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id = (int)($_POST['id'] ?? 0);
                $response = $manager->delete($id);
            }
            break;

        case 'delete_pesan':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                try {
                    $id = (int)($_POST['id'] ?? 0);
                    $db->execute("DELETE FROM pesan WHERE id = ?", "i", [$id]);
                    
                    // Log activity
                    log_activity('DELETE_PESAN', "Message ID $id deleted.");
                    
                    $response = [
                        'success' => true,
                        'message' => 'Pesan berhasil dihapus'
                    ];
                } catch (Exception $e) {
                    $response = [
                        'success' => false,
                        'message' => 'Gagal menghapus pesan: ' . $e->getMessage()
                    ];
                }
            }
            break;

        case 'get':
            $id = (int)($_GET['id'] ?? 0);
            $berita = $manager->getById($id);
            
            if ($berita) {
                $response = [
                    'success' => true,
                    'data' => $berita
                ];
            } else {
                $response = ['success' => false, 'message' => 'Berita tidak ditemukan'];
            }
            break;

        case 'list':
            $limit = (int)($_GET['limit'] ?? 10);
            $offset = (int)($_GET['offset'] ?? 0);
            $berita_list = $manager->getAll($limit, $offset);
            
            $response = [
                'success' => true,
                'data' => $berita_list
            ];
            break;
    }
} catch (Throwable $e) {
    $response = [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server. Silakan coba lagi.'
    ];
} finally {
    restore_error_handler();
    if (ob_get_level() > 0) {
        ob_clean();
    }
}

echo json_encode($response);
?>