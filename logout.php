<?php
/**
 * Proses logout lalu kembali ke beranda.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

logout_user();
session_start(); // mulai session baru hanya untuk menampilkan pesan flash
set_flash('info', 'Anda telah keluar. Sampai jumpa kembali!');
header('Location: ' . base_url('index.php'));
exit;
