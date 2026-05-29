<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class DatabaseTest extends TestCase
{
    private ?PDO $db = null;

    protected function setUp(): void
    {
        // Gunakan database TEST, bukan production
        $host = 'localhost';
        $dbname = 'profil_sekolah_test';
        $user = 'root';
        $pass = '';

        try {
            $this->db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            $this->fail("Koneksi gagal: " . $e->getMessage());
        }
    }

    protected function tearDown(): void
    {
        $this->db = null;
    }

    public function testKoneksiBerhasil(): void
    {
        $this->assertInstanceOf(PDO::class, $this->db);
    }

    public function testTabelUtamaAda(): void
    {
        // Sesuaikan nama tabel sesuai 01_schema.sql
        $tabelWajib = ['users', 'berita', 'kontak', 'profil'];
        foreach ($tabelWajib as $tabel) {
            $stmt = $this->db->query("SHOW TABLES LIKE '$tabel'");
            $this->assertTrue($stmt->rowCount() > 0, "Tabel $tabel tidak ditemukan");
        }
    }
}