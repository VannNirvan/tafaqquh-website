<?php
session_start();

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panel Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="h-full bg-gray-100">
    <div class="grid grid-cols-1 md:grid-cols-2 h-full">
        <!-- Illustration Panel -->
        <div class="hidden md:flex flex-col justify-center items-center p-12 bg-gradient-to-br from-[#1B5E20] to-green-700 text-white text-center">
            <h1 class="text-4xl font-bold">Tafaqquh Fiddin</h1>
            <p class="mt-4 text-lg max-w-xs">Selamat datang di Panel Admin. Silakan login untuk mengelola konten website.</p>
        </div>

        <!-- Form Panel -->
        <div class="flex flex-col justify-center items-center p-6">
            <div class="w-full max-w-sm">
                <form action="login_process.php" method="post" class="bg-white p-8 rounded-2xl shadow-xl">
                    <h2 class="text-2xl font-bold text-center text-[#1B5E20] mb-6">Admin Login</h2>
                    
                    <?php
                    if (isset($_GET['error'])) {
                        echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4 text-sm" role="alert">' . htmlspecialchars($_GET['error']) . '</div>';
                    }
                    ?>
                    
                    <div class="mb-4">
                        <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                        <input type="text" name="username" id="username" required autofocus class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#1B5E20]">
                    </div>
                    <div class="mb-6">
                        <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                        <input type="password" name="password" id="password" required class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#1B5E20]">
                    </div>
                    <button type="submit" class="w-full bg-[#1B5E20] hover:bg-[#103d13] text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition-colors">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>