<?php
require_once '../config.php'; // Path to root config.php

// Check if customer is logged in
if (!isset($_SESSION['cust_id'])) {
    header('Location: ../ManageLogin/login.php');
    exit;
}

$cust_id = $_SESSION['cust_id'];

// Fetch customer orders (with item count and total)
$orders = [];
try {
    $stmt = $pdo->prepare("
        SELECT 
            o.order_id, 
            o.order_date, 
            o.total_price, 
            o.status, 
            o.address,
            COUNT(oi.order_item_id) as item_count,
            GROUP_CONCAT(p.product_name SEPARATOR ', ') as product_names,
            SUM(oi.subtotal) as items_total
        FROM orders o 
        LEFT JOIN order_item oi ON o.order_id = oi.order_id 
        LEFT JOIN product p ON oi.product_id = p.product_id 
        WHERE o.cust_id = ? 
        GROUP BY o.order_id 
        ORDER BY o.order_date DESC
    ");
    $stmt->execute([$cust_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Use total_price (includes RM10 delivery) for display
    foreach ($orders as &$order) {
        $order['display_total'] = $order['total_price']; // Always use grand total (subtotal + shipping)
    }
} catch (PDOException $e) {
    error_log("Orders fetch error: " . $e->getMessage());
    $orders = []; // Fallback to empty
}

// Variables for header (same as other pages)
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$cartCount = $_SESSION['cart_count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Orders | TenunLoka</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@400;500;600&display=swap');
    :root { 
      --royal-yellow:#F5D042; 
      --dark-yellow:#D4A418; 
      --light-yellow:#FFF5D2; 
      --rich-brown:#3A2D1C; 
    }
    body { 
      font-family:'Poppins',sans-serif; 
      background-color:#FFF9EA; 
      color:var(--rich-brown); 
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .playfair { font-family:'Playfair Display',serif; }
    .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
    /* Header improvements */
    header .container {
      max-width: 1200px;
    }
    /* Search input */
    .search-input {
      width: 280px;
      transition: width 0.3s ease;
    }
    .search-input:focus {
      width: 360px;
    }
    /* Cart badge */
    .cart-badge {
      font-size: 0.75rem;
      line-height: 1rem;
      min-width: 1.25rem;
      height: 1.25rem;
    }
    /* Orders-specific styles (professional table/cards) */
    .orders-header {
      background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%);
      color: var(--rich-brown);
    }
    .orders-header .accent-icon {
      color: var(--rich-brown);
    }
    .order-card {
      background: white;
      border-radius: 0.5rem;
      box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
      border-left: 4px solid var(--royal-yellow);
      transition: box-shadow 0.3s ease;
    }
    .order-card:hover {
      box-shadow: 0 4px 12px rgb(0 0 0 / 0.15);
    }
    .status-badge {
      padding: 0.25rem 0.75rem;
      border-radius: 9999px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
    }
    .status-pending { background-color: #fef3c7; color: #92400e; }
    .status-shipped { background-color: #dbeafe; color: #1e40af; }
    .status-delivered { background-color: #d1fae5; color: #065f46; }
    .accent-bg { background-color: var(--royal-yellow); }
    .accent-hover { background-color: var(--dark-yellow); }
    .primary-text { color: var(--rich-brown); }
    .primary-icon { color: var(--rich-brown); }
    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      background: white;
      border-radius: 0.5rem;
      box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
    }
    .empty-icon {
      color: var(--royal-yellow);
      font-size: 4rem;
      margin-bottom: 1rem;
    }
    /* Footer */
    footer {
      flex-shrink: 0;
      margin-top: auto;
    }
    /* Responsive table to cards */
    @media (max-width: 768px) {
      .order-table { display: none; }
      .order-cards { display: block; }
    }
    @media (min-width: 769px) {
      .order-cards { display: none; }
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- Top Navigation (same as checkout/success) -->
  <header class="royal-gradient shadow-md">
    <div class="container mx-auto px-6 py-3 flex items-center justify-between">
      <!-- Logo -->
      <div class="flex items-center space-x-3">
        <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-12">
        <span class="text-3xl font-semibold text-white playfair select-none">TenunLoka</span>
      </div>

      <!-- Search Form -->
      <form action="" method="GET" class="flex flex-1 max-w-xl mx-6">
        <input 
          type="text" 
          name="search" 
          placeholder="Search products, categories..." 
          value="<?= htmlspecialchars($searchTerm) ?>"
          class="search-input pl-4 pr-3 py-2 rounded-l-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 text-sm w-full"
          aria-label="Search products"
        >
        <button 
          type="submit" 
          class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-r-md transition flex items-center justify-center"
          aria-label="Search"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
          </svg>
        </button>
      </form>

      <!-- Cart and Profile -->
      <div class="flex items-center space-x-4">
        <!-- Cart Icon -->
        <a href="../Cart/cart.php" class="relative p-2 rounded-full hover:bg-yellow-600 transition" title="View Cart" aria-label="View Cart">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
          <?php if ($cartCount > 0): ?>
            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center cart-badge">
              <?= $cartCount ?>
            </span>
          <?php endif; ?>
        </a>

        <!-- Include Alpine.js (needed for dropdown to work) -->
        <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

        <!-- Profile Icon with Dropdown -->
        <div x-data="{ open: false }" class="relative inline-block text-left">

          <!-- Profile Icon Button -->
          <button 
            @click="open = !open"
            class="p-2 rounded-full hover:bg-yellow-600 transition"
            title="Profile"
            aria-label="Profile"
          >
            <svg xmlns="http://www.w3.org/2000/svg" 
              class="h-6 w-6 text-white" 
              fill="none" 
              viewBox="0 0 24 24" 
              stroke="currentColor" 
              stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" 
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </button>

          <!-- Dropdown Menu -->
          <div
            x-show="open"
            @click.away="open = false"
            x-transition
            class="absolute right-0 mt-2 w-48 bg-white border border-yellow-200 rounded-lg shadow-lg z-50 overflow-hidden"
          >
            <a 
              href="../ManageLogin/editProfile.php" 
              @click="open = false"
              class="block px-4 py-2 text-sm text-[var(--rich-brown)] hover:bg-[var(--light-yellow)] transition"
            >
              Edit Profile
            </a>
           <a href="../ManageLogin/logout.php"
              class="sidebar-item flex items-center p-2 rounded-lg text-red-600">
                <svg class="w-5 h-5 mr-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2"
                  viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" />
              </svg>
            Logout
            </a>

          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="container mx-auto max-w-6xl px-6 py-8 flex-grow">
    <!-- Orders Header -->
    <div class="orders-header p-6 mb-6 rounded-xl">
      <div class="flex items-center space-x-3">
        <i class="fas fa-list accent-icon text-xl"></i>
        <h1 class="text-2xl font-bold playfair">My Orders</h1>
      </div>
      <p class="subtitle mt-2 text-sm">View your order history and track status.</p>
    </div>

    <?php if (empty($orders)): ?>
      <!-- Empty State -->
      <div class="empty-state">
        <i class="fas fa-shopping-bag empty-icon"></i>
        <h2 class="text-xl font-semibold primary-text mb-2">No Orders Yet</h2>
        <p class="text-gray-600 mb-6">You haven't placed any orders. Start shopping to see your history here!</p>
        <a href="../index.php" class="accent-bg hover:accent-hover text-gray-900 font-bold px-8 py-3 rounded-lg shadow-lg transition flex items-center justify-center mx-auto">
          <i class="fas fa-shopping-bag mr-2"></i>
          Continue Shopping
        </a>
      </div>
    <?php else: ?>
      <!-- Desktop Table View -->
      <div class="order-table overflow-x-auto bg-white rounded-lg shadow-lg mb-6">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total (incl. Delivery)</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach ($orders as $order): ?>
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="font-semibold">#<?= str_pad($order['order_id'], 6, '0', STR_PAD_LEFT) ?></span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  <?= date('d M Y', strtotime($order['order_date'])) ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="status-badge status-<?= htmlspecialchars($order['status']) ?>">
                    <?= ucfirst(htmlspecialchars($order['status'])) ?>
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900"><?= $order['item_count'] ?> item<?= $order['item_count'] > 1 ? 's' : '' ?></div>
                  <?php if (!empty($order['product_names'])): ?>
                    <div class="text-xs text-gray-500 truncate max-w-xs"><?= htmlspecialchars($order['product_names']) ?></div>
                  <?php endif; ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                  RM <?= number_format($order['display_total'], 2) ?> (incl. RM10 delivery)
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards View -->
      <div class="order-cards space-y-4 md:hidden">
        <?php foreach ($orders as $order): ?>
          <div class="order-card p-6">
            <div class="flex justify-between items-start mb-3">
              <span class="font-semibold text-lg">#<?= str_pad($order['order_id'], 6, '0', STR_PAD_LEFT) ?></span>
              <span class="status-badge status-<?= htmlspecialchars($order['status']) ?>">
                <?= ucfirst(htmlspecialchars($order['status'])) ?>
              </span>
            </div>
            <div class="text-sm text-gray-600 mb-3">
              <i class="fas fa-calendar mr-1"></i> <?= date('d M Y', strtotime($order['order_date'])) ?>
            </div>
            <div class="text-sm text-gray-900 mb-3">
              <i class="fas fa-box mr-1"></i> <?= $order['item_count'] ?> item<?= $order['item_count'] > 1 ? 's' : '' ?>: <?= htmlspecialchars($order['product_names'] ?? 'N/A') ?>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-lg font-bold primary-text">RM <?= number_format($order['display_total'], 2) ?> (incl. RM10 delivery)</span>
              <a href="order_details.php?id=<?= $order['order_id'] ?>" class="accent-bg hover:accent-hover text-gray-900 font-bold px-4 py-2 rounded-lg text-sm flex items-center">
                <i class="fas fa-eye mr-1"></i> View Details
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Footer (restored to match theme) -->
  <footer class="royal-gradient text-rich-brown py-6 select-none">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy;