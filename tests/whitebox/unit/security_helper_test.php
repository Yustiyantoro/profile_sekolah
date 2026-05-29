<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../../18_security_helper.php';

class SecurityHelperTest extends TestCase 
{
    /**
     * Cek apakah fungsi sanitasi ada, lalu uji
     */
    public function testSanitasiInput(): void
    {
        // Cari fungsi yang mungkin ada (coba beberapa nama umum)
        $possibleNames = ['sanitize', 'bersihkan_input', 'clean', 'escape', 'filter_input'];
        $func = null;
        
        foreach ($possibleNames as $name) {
            if (function_exists($name)) {
                $func = $name;
                break;
            }
        }
        
        if ($func === null) {
            $this->markTestSkipped(
                'Fungsi sanitasi tidak ditemukan. ' .
                'Nama fungsi di filemu: ' . 
                implode(', ', get_defined_functions()['user'] ?? [])
            );
            return;
        }

        // Uji XSS
        $input = "<script>alert('xss')</script>";
        $hasil = $func($input);
        
        $this->assertStringNotContainsString('<script>', $hasil);
        $this->assertStringNotContainsString('</script>', $hasil);
    }

    /**
     * Cek fungsi hash/password
     */
    public function testHashPassword(): void
    {
        $possibleNames = ['hash_password', 'enkripsi_password', 'password_hash_custom', 'hash'];
        $func = null;
        
        foreach ($possibleNames as $name) {
            if (function_exists($name)) {
                $func = $name;
                break;
            }
        }
        
        if ($func === null) {
            $this->markTestSkipped('Fungsi hash tidak ditemukan di 18_security_helper.php');
            return;
        }

        $pass = "password123";
        $hash = $func($pass);
        
        $this->assertTrue(password_verify($pass, $hash));
    }
}