<?php
session_start();

// ─── Koneksi database ──────────────────────────────────────────
$host   = 'localhost';
$dbname = 'db_sekolah';
$dbuser = 'root';
$dbpass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// ─── Ambil input ───────────────────────────────────────────────
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$role     = $_POST['role'] ?? 'user';   // 'admin' atau 'user'

// Validasi input kosong
if (empty($username) || empty($password)) {
    header("Location: index.php?role=$role&error=empty");
    exit;
}

// ─── Proses berdasarkan role ───────────────────────────────────
if ($role === 'admin') {

    // ── LOGIN ADMIN ──
    // Tabel: admin | kolom: id, username, password, nama_admin
    // Password disimpan plain text di DB
    $stmt = $pdo->prepare("SELECT * FROM `admin` WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Cek username ada & password cocok (plain text)
    if (!$user || $user['password'] !== $password) {
        header("Location: index.php?role=admin&error=invalid");
        exit;
    }

    // Buat session admin
    session_regenerate_id(true);
    $_SESSION['loggedin']  = true;
    $_SESSION['role']      = 'admin';
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['nama']      = $user['nama_admin'] ?? $user['username']; // kolom nama_admin

    header("Location: hal_admin.php");
    exit;

} else {

    // ── LOGIN USER ──
    // Tabel: users | kolom: id, username, password, nama, email
    $stmt = $pdo->prepare("SELECT * FROM `users` WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Cek username ada & password cocok (plain text)
    if (!$user || $user['password'] !== $password) {
        header("Location: index.php?role=user&error=invalid");
        exit;
    }

    // Buat session user
    session_regenerate_id(true);
    $_SESSION['loggedin']  = true;
    $_SESSION['role']      = 'user';
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['nama']      = $user['nama'] ?? $user['username'];

    header("Location: hal_admin.php");
    exit;
}