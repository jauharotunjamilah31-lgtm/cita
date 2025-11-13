<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Petualangan Harta Karun</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center h-screen">
  <div class="bg-gray-800 p-8 rounded-lg shadow-lg w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">Masuk ke Petualangan</h2>
    <?php if (isset($error)): ?>
      <p class="text-red-400 text-center mb-3"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required
             class="w-full p-2 mb-3 rounded bg-gray-700 focus:outline-none">
      <input type="password" name="password" placeholder="Password" required
             class="w-full p-2 mb-4 rounded bg-gray-700 focus:outline-none">
      <button type="submit"
              class="w-full bg-green-500 hover:bg-green-600 py-2 rounded">Masuk</button>
    </form>
    <p class="text-center mt-3 text-gray-400">Belum punya akun? 
      <a href="register.php" class="text-blue-400 hover:underline">Daftar</a>
    </p>
  </div>
</body>
</html>
