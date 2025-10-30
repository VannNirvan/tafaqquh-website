<?php
// login_process.php - Memproses data login dari form

// Mulai sesi
session_start();

// Jika pengguna sudah login, arahkan ke dashboard
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}

// Sertakan koneksi database
require_once '../includes/db_connection.php';

// Pastikan request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Validasi input
    if (empty($username) || empty($password)) {
        header("location: login.php?error=Username dan Password tidak boleh kosong");
        exit;
    }

    // Siapkan statement SQL untuk mengambil data user
    $sql = "SELECT id, username, password, role, nama_lengkap FROM users WHERE username = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $param_username);
        $param_username = $username;

        if ($stmt->execute()) {
            $stmt->store_result();

            // Jika username ditemukan
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($id, $username, $hashed_password, $role, $nama_lengkap);
                if ($stmt->fetch()) {
                    // Verifikasi password
                    if (base64_decode($hashed_password) == $password) { // Insecure: Using base64 as requested
                        // Password benar, mulai sesi baru
                        session_regenerate_id();
                        
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["username"] = $username;
                        $_SESSION["role"] = $role;
                        $_SESSION["nama_lengkap"] = $nama_lengkap;

                        // Arahkan ke dashboard
                        header("location: dashboard.php");
                        exit;
                    } else {
                        // Password salah
                        header("location: login.php?error=Username atau password salah.");
                        exit;
                    }
                }
            } else {
                // Username tidak ditemukan
                header("location: login.php?error=Username atau password salah.");
                exit;
            }
        } else {
            // Error saat eksekusi query
            header("location: login.php?error=Oops! Terjadi kesalahan. Silakan coba lagi nanti.");
            exit;
        }
        $stmt->close();
    }
    $conn->close();
} else {
    // Jika bukan request POST, arahkan kembali ke login
    header("location: login.php");
    exit;
}
?>
