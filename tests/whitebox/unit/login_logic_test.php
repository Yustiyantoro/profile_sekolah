<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class LoginFlowTest extends TestCase
{
    private PDO $db;

    protected function setUp(): void
    {
        $this->db = new PDO('mysql:host=localhost;dbname=profil_sekolah_test;charset=utf8mb4', 'root', '');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Siapkan data test
        $this->db->exec("DELETE FROM users WHERE username = 'testuser'");
        
        $hash = password_hash('testpass123', PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, password, nama, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['testuser', $hash, 'User Test', 'user']);
    }

    protected function tearDown(): void
    {
        $this->db->exec("DELETE FROM users WHERE username = 'testuser'");
    }

    public function testLoginKredensialValid(): void
    {
        // Simulasi query yang ada di 07_login.php
        $username = 'testuser';
        $password = 'testpass123';
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($user);
        $this->assertTrue(password_verify($password, $user['password']));
    }

    public function testLoginPasswordSalah(): void
    {
        $username = 'testuser';
        $password = 'salah';
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertFalse(password_verify($password, $user['password']));
    }

    public function testLoginUserTidakAda(): void
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute(['ghostuser']);
        
        $this->assertEquals(0, $stmt->rowCount());
    }
}