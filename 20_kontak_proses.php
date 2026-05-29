<?php
// ============================================================
// PURPOSE: Memproses pengiriman formulir kontak oleh pengunjung,
//          menyaring masukan, memverifikasi token CSRF, dan menyimpan ke DB.
// ============================================================

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '02_db_connect.php';
require_once 'helpers/18_security_helper.php';

$response = ['success' => false, 'message' => 'Metode request tidak valid'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact_identifier = 'contact|' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $rate_check = check_login_attempts($contact_identifier);

    // 1. VERIFIKASI CSRF TOKEN
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $response = ['success' => false, 'message' => 'Validasi keamanan CSRF gagal. Silakan coba lagi.'];
    } elseif (!$rate_check['allowed']) {
        $response = ['success' => false, 'message' => $rate_check['message']];
    } else {
        // 2. SANITASI MASUKAN
        $nama    = sanitize_input($_POST['nama'] ?? '');
        $email   = strtolower(trim($_POST['email'] ?? ''));
        $telepon = preg_replace('/[^0-9+]/', '', sanitize_input($_POST['telepon'] ?? ''));
        $subjek  = sanitize_input($_POST['subjek'] ?? '');
        $pesan   = sanitize_input($_POST['pesan'] ?? '');

        // Validasi Email
        $clean_email = sanitize_email($email);

        // 3. VALIDASI BIDANG WAJIB
        if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
            record_login_attempt($contact_identifier);
            $remaining = max(0, (int) (check_login_attempts($contact_identifier)['remaining'] ?? 0));
            $response = ['success' => false, 'message' => 'Semua kolom bertanda bintang (*) wajib diisi.'];
        } elseif (!$clean_email) {
            record_login_attempt($contact_identifier);
            $response = ['success' => false, 'message' => 'Format email tidak valid.'];
        } elseif (strlen($pesan) < 10) {
            record_login_attempt($contact_identifier);
            $response = ['success' => false, 'message' => 'Pesan minimal terdiri dari 10 karakter.'];
        } else {
            try {
                // 4. SIMPAN KE DATABASE
                $db->execute(
                    "INSERT INTO pesan (nama, email, telepon, subjek, pesan) VALUES (?, ?, ?, ?, ?)",
                    "sssss",
                    [$nama, $clean_email, $telepon, $subjek, $pesan]
                );

                clear_login_attempts($contact_identifier);

                $response = [
                    'success' => true,
                    'message' => '✓ Terima kasih! Pesan Anda telah berhasil dikirim dan disimpan ke sistem kami.'
                ];
            } catch (Exception $e) {
                record_login_attempt($contact_identifier);
                $response = ['success' => false, 'message' => 'Gagal mengirim pesan. Silakan coba lagi nanti.'];
                if (DEBUG_MODE) {
                    $response['error_details'] = $e->getMessage();
                }
            }
        }
    }
}

echo json_encode($response);
exit;
?>