<?php
chdir('admin');
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['csrf_token'] = 'test';
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = [
    'judul' => 'Test berita',
    'kategori' => 'Pengumuman',
    'konten' => 'Isi berita',
    'csrf_token' => 'test'
];
$_FILES = [];
$_GET = [];
include '09_admin_proses.php';
