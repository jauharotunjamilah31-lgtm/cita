<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Petualangan Harta Karun</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Background bergaya bajak laut */
    body {
      background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80');
      background-size: cover;
      background-position: center;
      height: 100vh;
      overflow: hidden;
    }

    /* Efek overlay kabut laut */
    .overlay {
      background: rgba(0, 0, 0, 0.5);
      position: absolute;
      inset: 0;
    }

    /* Animasi kapal berlayar */
    .ship {
      position: absolute;
      bottom: 80px;
      left: -200px;
      width: 150px;
      animation: sail 20s linear infinite;
    }

    @keyframes sail {
      0% { left: -200px; transform: rotate(0deg); }
      50% { left: calc(100% + 200px); transform: rotate(3deg); }
      100% { left: -200px; transform: rotate(0deg); }
    }

    /* Awan bergerak */
    .cloud {
      position: absolute;
      top: 50px;
      width: 200px;
      opacity: 0.7;
      animation: drift 60s linear infinite;
    }

    @keyframes drift {
      0% { left: -250px; }
      100% { left: 110%; }
    }
  </style>
</head>
<body class="relative text-white flex flex-col items-center justify-center text-center">

  <!-- Lapisan kabut -->
  <div class="overlay"></div>

  <!-- Elemen animasi awan -->
  <img src="https://pngimg.com/uploads/cloud/cloud_PNG27.png" alt="cloud" class="cloud" style="animation-delay: 0s;">
  <img src="https://pngimg.com/uploads/cloud/cloud_PNG27.png" alt="cloud" class="cloud" style="top: 120px; animation-delay: 20s; width:250px;">

  <!-- Kapal bajak laut -->
  <img src="https://i1.wp.com/img.lovepik.com/original_origin_pic/19/01/09/be2e29c09c3ab8db0b821aa55c3810db.png_wh860.png" alt="kapal" class="ship">

  <!-- Konten utama -->
  <div class="relative z-10 bg-black bg-opacity-50 p-8 rounded-lg shadow-lg backdrop-blur-md">
    <h1 class="text-4xl font-bold mb-4 text-yellow-300 drop-shadow-lg">🏴‍☠️ Selamat Datang, <?= htmlspecialchars($user) ?>!</h1>
    <p class="text-lg mb-6 text-gray-200">Angin laut berhembus lembut... Petualanganmu dimulai di pulau terpencil ini!</p>

    <div class="flex gap-4 justify-center">
      <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-white font-semibold transition">Keluar</a>
      <a href="#" class="bg-yellow-500 hover:bg-yellow-600 px-4 py-2 rounded-lg text-black font-semibold transition">Mulai Mencari Harta</a>
    </div>
  </div>

</body>
</html>
