<?php
session_start();

// Allow only admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

// Use the correct session key
$admin_id = $_SESSION['admin_id'] ?? null;
$adminName = $_SESSION['name'] ?? 'Admin';

if (!$admin_id) {
    session_destroy();
    header("Location: ../ManageLogin/login.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/** Helper function to fetch single values */
function fetch_single_value(mysqli $conn, string $sql, string $field = 'total') {
    $res = $conn->query($sql);
    if ($res === false) return 0;
    $row = $res->fetch_assoc();
    return $row[$field] ?? 0;
}

// Fetch data
$totalCustomers = fetch_single_value($conn, "SELECT COUNT(*) AS total FROM customer");
$totalStaff = fetch_single_value($conn, "SELECT COUNT(*) AS total FROM staff");
$totalProducts = fetch_single_value($conn, "SELECT COUNT(*) AS total FROM product");
$totalOrders = fetch_single_value($conn, "SELECT COUNT(*) AS total FROM `order`");
$totalPayments = fetch_single_value($conn, "SELECT IFNULL(SUM(amount),0) AS total FROM payment");

// Products by category
$categoryResult = $conn->query("SELECT category, COUNT(*) as count FROM product GROUP BY category");
$categories = $categoryResult ? $categoryResult->fetch_all(MYSQLI_ASSOC) : [];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard | TenunLoka</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap');

    :root {
      --royal-yellow: #F5D042;
      --dark-yellow: #D4A418;
      --light-yellow: #FFF5D2;
      --rich-brown: #3A2D1C;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #FFF9EA;
      color: var(--rich-brown);
    }

    .playfair { font-family: 'Playfair Display', serif; }

    .royal-gradient {
      background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%);
    }

    .sidebar-item:hover { background-color: var(--light-yellow); }
    .sidebar-item.active { background-color: var(--light-yellow); font-weight: 600; }

    .card {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      padding: 2rem;
      transition: box-shadow 0.3s ease;
      border: 1px solid rgba(212, 164, 24, 0.1);
    }

    .card:hover {
      box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .card-header {
      font-weight: 600;
      color: var(--dark-yellow);
      margin-bottom: 1rem;
      border-bottom: 2px solid var(--light-yellow);
      padding-bottom: 0.75rem;
      font-size: 1.1rem;
      letter-spacing: 0.5px;
    }

    .card-icon {
      width: 48px;
      height: 48px;
      background: linear-gradient(135deg, var(--royal-yellow), var(--dark-yellow));
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1rem;
      color: white;
      font-size: 1.5rem;
    }

    .card-value {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--dark-yellow);
      margin: 0;
      text-align: center;
    }

    .card-label {
      font-size: 0.875rem;
      color: var(--rich-brown);
      opacity: 0.7;
      text-align: center;
      margin-top: 0.5rem;
      font-weight: 500;
    }

    .footer {
      background-color: var(--royal-yellow);
      color: var(--rich-brown);
    }

    .table-container {
      overflow-x: auto;
    }

    .data-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .data-table th {
      background-color: var(--light-yellow);
      color: var(--dark-yellow);
      font-weight: 600;
      padding: 1rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.875rem;
      border-bottom: 2px solid var(--dark-yellow);
    }

    .data-table td {
      padding: 1rem;
      border-bottom: 1px solid rgba(212, 164, 24, 0.1);
      color: var(--rich-brown);
    }

    .data-table tr:hover {
      background-color: var(--light-yellow);
      transition: background-color 0.2s ease;
    }

    .data-table tr:last-child td {
      border-bottom: none;
    }

    .welcome-section {
      background: white;
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      margin-bottom: 2rem;
      border: 1px solid rgba(212, 164, 24, 0.1);
    }

    .welcome-title {
      font-size: 2.25rem;
      font-weight: 600;
      color: var(--rich-brown);
      margin-bottom: 0.5rem;
      letter-spacing: -0.025em;
    }

    .role-info {
      font-size: 1rem;
      color: var(--dark-yellow);
      font-weight: 500;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FFF9EA]">

<!-- Header -->
<header class="royal-gradient shadow-lg">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <div class="flex items-center space-x-3">
      <img src="/Tenunloka/logo_tenun.png" alt="TenunLoka Logo" class="h-14">
      <span class="text-2xl font-semibold text-white playfair">TenunLoka Admin</span>
    </div>
    <div class="text-white font-medium">
      Welcome, <?= htmlspecialchars($adminName); ?>
    </div>
  </div>
</header>

<!-- Layout wrapper -->
<div class="flex flex-1">

<!-- Sidebar --> <aside class="w-64 bg-white border-r border-gray-200 shadow-lg"> 
  <nav class="p-6"> 
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h2> 
    <ul class="space-y-3 text-gray-700 text-sm font-medium"> 
      <li> <a href="../ManageLogin/editProfile.php" class="sidebar-item flex items-center p-2 rounded-lg">
         <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 6.196a9 9 0 01-13.758 11.608z" /> </svg> Profile </a>
         </li> 
         <li> <a href="../Product/adminProduct.php" class="sidebar-item flex items-center p-2 rounded-lg">
           <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"> 
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13" /> 
          </svg> Manage Products </a> </li> <li> <a href="../ManageOrder/admin_manage_orders.php" class="sidebar-item flex items-center p-2 rounded-lg"> 
            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"> 
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" /> </svg> View Orders </a> </li> <li> <a href="../Payment/admin_payments.php" class="sidebar-item flex items-center p-2 rounded-lg"> 
                <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c1.38 0 2.5-1.12 2.5-2.5S13.38 3 12 3 9.5 4.12 9.5 5.5 10.62 8 12 8zM12 14v8m0 0H6m6 0h6" /> 
              </svg> Payment List </a> </li> 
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
  <main class="flex-1 p-8 overflow-y-auto">
    <!-- Welcome Section -->
    <div class="welcome-section">
      <h1 class="welcome-title">
        Welcome, <?= htmlspecialchars($adminName); ?>
      </h1>
      <p class="role-info">Your role: <span class="font-semibold">Administrator</span></p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
      <div class="card text-center">
        <div class="card-icon">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
          </svg>
        </div>
        <h2 class="card-header">Total Customers</h2>
        <p class="card-value"><?= number_format($totalCustomers); ?></p>
        <p class="card-label">Active Users</p>
      </div>
      <div class="card text-center">
        <div class="card-icon">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
          </svg>
        </div>
        <h2 class="card-header">Total Staff</h2>
        <p class="card-value"><?= number_format($totalStaff); ?></p>
        <p class="card-label">Team Members</p>
      </div>
      <div class="card text-center">
        <div class="card-icon">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
        </div>
        <h2 class="card-header">Total Products</h2>
        <p class="card-value"><?= number_format($totalProducts); ?></p>
        <p class="card-label">Inventory Items</p>
      </div>
    </div>

    <!-- Orders & Payments -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
      <div class="card text-center">
        <div class="card-icon">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
        </div>
        <h2 class="card-header">Total Orders</h2>
        <p class="card-value"><?= number_format($totalOrders); ?></p>
        <p class="card-label">Processed Transactions</p>
      </div>
      <div class="card text-center">
        <div class="card-icon">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h2 class="card-header">Total Payments (RM)</h2>
        <p class="card-value">RM <?= number_format($totalPayments, 2); ?></p>
        <p class="card-label">Revenue Generated</p>
      </div>
    </div>

    <!-- Products by Category -->
    <div class="card">
      <h2 class="card-header">Products by Category</h2>
      <div class="table-container">
        <table class="data-table">
          <thead>
            <tr>
              <th>Category</th>
              <th class="text-right">Total Products</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($categories)): ?>
              <?php foreach ($categories as $row): ?>
                <tr>
                  <td class="font-medium"><?= htmlspecialchars($row['category']); ?></td>
                  <td class="text-right font-semibold text-dark-yellow"><?= number_format($row['count']); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="2" class="text-center py-8 text-gray-500">No categories found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

<!-- Footer -->
<footer class="footer py-6 mt-auto w-full">
  <div class="px-6 text-center text-sm">
    &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
  </div>
</footer>

</body>
</html>