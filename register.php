<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $conn->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - Petualangan Harta Karun</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center h-screen">
  <div class="bg-gray-800 p-8 rounded-lg shadow-lg w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">Daftar Pemain</h2>
    <?php if (isset($error)): ?>
      <p class="text-red-400 text-center mb-3"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required
             class="w-full p-2 mb-3 rounded bg-gray-700 focus:outline-none">
      <input type="password" name="password" placeholder="Password" required
             class="w-full p-2 mb-4 rounded bg-gray-700 focus:outline-none">
      <button type="submit"
              class="w-full bg-blue-500 hover:bg-blue-600 py-2 rounded">Daftar</button>
    </form>
    <p class="text-center mt-3 text-gray-400">Sudah punya akun? 
      <a href="login.php" class="text-blue-400 hover:underline">Masuk</a>
    </p>
  </div>
</body>
</html>
