<?php
session_start();

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panel Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-page-wrapper">
        <div class="login-illustration">
            <h1>Tafaqquh Fiddin</h1>
            <p>Selamat datang di Panel Admin. Silakan login untuk mengelola konten website.</p>
        </div>
        <div class="login-form-container">
            <div class="login-container">
                <form action="login_process.php" method="post" class="login-form">
                    <h2>Admin Login</h2>
                    
                    <?php
                    if (isset($_GET['error'])) {
                        echo '<p class="error-message">' . htmlspecialchars($_GET['error']) . '</p>';
                    }
                    ?>
                    
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" required autofocus>
                    </div>
                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>
                    </div>
                    <button type="submit" class="btn-login">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>