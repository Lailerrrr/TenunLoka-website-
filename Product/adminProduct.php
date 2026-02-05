<?php
session_start();

// Require login as admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../ManageLogin/login.php');
    exit;
}

// Use the correct session key names
$adminId   = $_SESSION['admin_id'] ?? 0;
$adminName = $_SESSION['name'] ?? 'Admin';

// DB connection
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all products with staff info (no approve actions here)
$sql = "SELECT p.*, s.staff_name 
        FROM product p 
        LEFT JOIN staff s ON s.staff_id = p.staff_id
        ORDER BY p.product_id DESC";
$products = $conn->query($sql);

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

    .playfair {
      font-family: 'Playfair Display', serif;
    }

    .royal-gradient {
      background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%);
    }

    .nav-item:hover {
      border-bottom: 3px solid var(--rich-brown);
    }

    .sidebar-item:hover {
      background-color: var(--light-yellow);
    }

    .sidebar-item {
      transition: background-color 0.3s;
    }

    .sidebar-item.active {
      background-color: var(--light-yellow);
      font-weight: 600;
    }

    .footer {
      background-color: var(--royal-yellow);
      color: var(--rich-brown);
    }

    .card {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      border: 1px solid rgba(212, 164, 24, 0.1);
      transition: box-shadow 0.3s ease;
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

    .product-section {
      background: white;
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      margin-bottom: 2rem;
      border: 1px solid rgba(212, 164, 24, 0.1);
    }

    .product-title {
      font-size: 2.25rem;
      font-weight: 600;
      color: var(--rich-brown);
      margin-bottom: 0.5rem;
      letter-spacing: -0.025em;
    }

    .product-subtitle {
      font-size: 1rem;
      color: var(--dark-yellow);
      font-weight: 500;
    }

    .table-container {
      overflow-x: auto;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .data-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      background-color: white;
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
      text-align: left;
    }

    .data-table td {
      padding: 1rem;
      border-bottom: 1px solid rgba(212, 164, 24, 0.1);
      color: var(--rich-brown);
      vertical-align: top;
    }

    .data-table tr:hover {
      background-color: var(--light-yellow);
      transition: background-color 0.2s ease;
    }

    .data-table tr:last-child td {
      border-bottom: none;
    }

    .status-badge {
      padding: 0.5rem 1rem;
      border-radius: 9999px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .status-approved {
      background-color: rgba(34, 197, 94, 0.1);
      color: #059669;
      border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .status-rejected {
      background-color: rgba(239, 68, 68, 0.1);
      color: #dc2626;
      border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .status-pending {
      background-color: rgba(245, 208, 66, 0.2);
      color: var(--dark-yellow);
      border: 1px solid rgba(245, 208, 66, 0.3);
    }

    .product-image {
      height: 3.5rem;
      width: 3.5rem;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid rgba(212, 164, 24, 0.1);
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .product-name {
      font-weight: 600;
      color: var(--rich-brown);
      margin-bottom: 0.25rem;
    }

    .product-meta {
      color: rgba(58, 45, 28, 0.7);
      margin-bottom: 0.25rem;
    }

    .product-desc {
      color: rgba(58, 45, 28, 0.6);
      font-size: 0.75rem;
      line-height: 1.4;
      max-width: 200px;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FFF9EA]">

  <!-- Header -->
  <header class="royal-gradient shadow-lg">
    <div class="container mx-auto px-6 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-2">
          <img src="/Tenunloka/logo_tenun.png" alt="TenunLoka Logo" class="h-14">
          <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka Admin</span>
        </div>
        <div class="text-white font-medium">
          Welcome, <?= htmlspecialchars($adminName); ?>
        </div>
      </div>
    </div>
  </header>

  <!-- Layout wrapper -->
  <div class="flex flex-1">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 shadow-lg">
      <nav class="p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h2>
        <ul class="space-y-3 text-gray-700 text-sm font-medium">
          <li>
            <a href="../Home/adminPage.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 3h7v7H3V3zm0 11h7v7H3v-7zm11-11h7v7h-7V3zm0 11h7v7h-7v-7z" />
              </svg>
              Dashboard
            </a>
          </li>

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
            <a href="../Product/adminProduct.php" class="sidebar-item flex items-center p-2 rounded-lg active">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13" />
              </svg>
              Manage Products
            </a>
          </li>
          <li>
            <a href="../ManageOrder/admin_manage_orders.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
              </svg>
              View Orders
            </a>
          </li>
          <li>
            <a href="../Payment/admin_payments.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 8c1.38 0 2.5-1.12 2.5-2.5S13.38 3 12 3 9.5 4.12 9.5 5.5 10.62 8 12 8zM12 14v8m0 0H6m6 0h6" />
              </svg>
              Payment List
            </a>
          </li>
          <li>
            <a href="../ManageLogin/logout.php" class="sidebar-item flex items-center p-2 rounded-lg text-red-600">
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
      <div class="max-w-6xl mx-auto">
        <!-- Product Read-only Section -->
        <div class="product-section">
          <h1 class="product-title playfair">Products</h1>
          <p class="product-subtitle">All products submitted by staff / synced from the app</p>

          <!-- Table Container -->
          <div class="table-container mt-6">
            <table class="data-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Product Details</th>
                  <th>Staff</th>
                  <th>Status</th>
                  <th>Image</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($products && $products->num_rows > 0): ?>
                  <?php while ($row = $products->fetch_assoc()): ?>
                    <tr>
                      <td class="font-semibold text-sm"><?= (int)$row['product_id'] ?></td>
                      <td>
                        <div class="product-name"><?= htmlspecialchars($row['product_name']) ?></div>
                        <div class="product-meta"><?= htmlspecialchars($row['category']) ?> · RM <?= number_format($row['price'], 2) ?> · Qty <?= htmlspecialchars($row['quantity']) ?></div>
                        <div class="product-desc"><?= htmlspecialchars(mb_substr($row['description'] ?? '', 0, 100)) ?><?= strlen($row['description'] ?? '') > 100 ? '...' : '' ?></div>
                      </td>
                      <td class="font-medium text-sm"><?= htmlspecialchars($row['staff_name'] ?? '—') ?></td>
                      <td>
                        <?php
                          $status = $row['status'] ?? 'pending';
                          $badgeClass = $status === 'approved' ? 'status-approved' : ($status === 'rejected' ? 'status-rejected' : 'status-pending');
                        ?>
                        <span class="status-badge <?= $badgeClass ?>"><?= htmlspecialchars(ucfirst($status)) ?></span>
                      </td>
                      <td>
                        <?php if (!empty($row['image'])): 
                              // If image seems to be a full URL, use it directly; otherwise, use local uploads path
                              $imgSrc = (strpos($row['image'], 'http') === 0) ? $row['image'] : 'uploads/' . $row['image'];
                        ?>
                          <img src="<?= htmlspecialchars($imgSrc) ?>" 
                               class="product-image" 
                               alt="<?= htmlspecialchars($row['product_name']) ?>">
                        <?php else: ?>
                          <span class="text-xs text-gray-400 italic">No image</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                      No products found.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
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
