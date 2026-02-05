<?php
session_start();

// Allow only staff
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

// Ensure session variables exist
$staff_id   = $_SESSION['id'] ?? 0;
$staffName  = $_SESSION['name'] ?? "Staff";
$staffRole  = $_SESSION['role'] ?? "Staff"; // role label

// DB connection
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Staff Dashboard | TenunLoka</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap');

  :root {
    --royal-yellow: #F5D042;
    --dark-yellow: #D4A418;
    --light-yellow: #FFF5D2;
    --rich-brown: #3A2D1C;
  }

  body { font-family: 'Poppins', sans-serif; background-color: #FFF9EA; color: var(--rich-brown); }
  .playfair { font-family: 'Playfair Display', serif; }
  .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
  .nav-item:hover { border-bottom: 3px solid var(--rich-brown); }
  .sidebar-item:hover { background-color: var(--light-yellow); }
  .sidebar-item { transition: background-color 0.3s; }
  .sidebar-item.active { background-color: var(--light-yellow); font-weight: 600; }
  .footer { background-color: var(--royal-yellow); color: var(--rich-brown); }
  .card { background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
  .card-header { border-bottom: 2px solid var(--dark-yellow); padding-bottom: 6px; margin-bottom: 12px; }
</style>
</head>
<body class="flex flex-col min-h-screen">

<!-- Header -->
<header class="royal-gradient shadow-lg">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <div class="flex items-center space-x-3">
      <img src="/Tenunloka/logo_tenun.png" alt="Logo" class="h-14">
      <span class="text-2xl font-semibold text-white playfair">TenunLoka Staff</span>
    </div>
    <nav class="hidden md:flex space-x-6 text-white font-medium text-lg">
      <span>Hello, <?= htmlspecialchars($staffName) ?> 👋</span>
    </nav>
  </div>
</header>

<!-- Layout -->
<div class="flex flex-1">

 <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 shadow-lg">
      <nav class="p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h2>
        <ul class="space-y-3 text-gray-700 text-sm font-medium">
          <li>
            <a href="../ManageLogin/editProfile.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M5.121 17.804A9 9 0 1118.88 6.196a9 9 0 01-13.758 11.608z" />
              </svg>
              Profile
            </a>
          </li>
          <li>
            <a href="../Product/staffProduct.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13" />
              </svg>
              Manage Products
            </a>
          </li>
          <li>
            <a href="../ManageOrder/viewOrders.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
              </svg>
              View Orders
            </a>
          </li>
          <li>
            <a href="../Payment/staff_payments.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 8c1.38 0 2.5-1.12 2.5-2.5S13.38 3 12 3 9.5 4.12 9.5 5.5 10.62 8 12 8zM12 14v8m0 0H6m6 0h6" />
              </svg>
              Payment List
            </a>
          </li>
          <li>
            <a href="../ManageLogin/logout.php"
   class="sidebar-item flex items-center p-2 rounded-lg text-red-600">
   <svg class="w-5 h-5 mr-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24">
     <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" />
   </svg>
   Logout
</a>

          </li>
        </ul>
      </nav>
    </aside>

  <!-- Main Content -->
  <main class="flex-1 p-8">
    <h1 class="text-3xl font-semibold mb-4 text-gray-800">Welcome, <?= htmlspecialchars($staffName) ?> 👋</h1>
    <p class="mb-6">Your role: <?= htmlspecialchars($staffRole) ?></p>

    <!-- Announcements / Updates -->
    <div class="card">
      <h2 class="text-2xl font-semibold text-gray-800 card-header">Staff Reminders</h2>
      <ul class="list-disc list-inside text-gray-700 space-y-2">
        <li>Ensure all product details are correct before uploading.</li>
        <li>Keep track of new orders and updates regularly.</li>
        <li>Stay motivated every product you add helps TenunLoka grow! 🌼</li>

      </ul>
    </div>
  </main>
</div>

<!-- Footer -->
<footer class="footer mt-auto py-6 w-full">
  <div class="container mx-auto text-center text-sm">&copy; 2025 TenunLoka. All rights reserved.</div>
</footer>

</body>
</html>
