<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class RegisterFlowTest extends TestCase
{
    private PDO $db;

    protected function setUp(): void
    {
        $this->db = new PDO('mysql:host=localhost;dbname=profil_sekolah_test;charset=utf8mb4', 'root', '');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->exec("DELETE FROM users WHERE username LIKE 'test_%'");
    }

    public function testDuplikatUsername(): void
    {
        // Insert pertama
        $stmt = $this->db->prepare("INSERT INTO users (username, password, nama, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['test_new', 'hash', 'Nama', 'user']);
        
        // Cek duplikat
        $stmt2 = $this->db->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt2->execute(['test_new']);
        $count = $stmt2->fetchColumn();
        
        $this->assertEquals(1, $count, "Username duplikat terdeteksi");
    }

    public function testEmailValidasi(): void
    {
        $email = "bukan-email";
        $this->assertFalse(filter_var($email, FILTER_VALIDATE_EMAIL) !== false);
        
        $emailValid = "user@sekolah.sch.id";
        $this->assertTrue(filter_var($emailValid, FILTER_VALIDATE_EMAIL) !== false);
    }
}