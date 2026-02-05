<?php
require_once '../config.php'; // Path to root config.php

// Check if success session is set; redirect if not
if (!isset($_SESSION['order_success'])) {
    header('Location: checkout.php');
    exit;
}

$order_id = $_SESSION['order_success'];

// Fetch order details from DB for display
$order_details = null;
$payment_method = 'N/A';
try {
    // Get order info
    $stmt = $pdo->prepare("SELECT order_date, total_price, status, address, remarks FROM orders WHERE order_id = ? AND cust_id = ?");
    $stmt->execute([$order_id, $_SESSION['cust_id']]);
    $order_details = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get payment method (latest payment for this order via cust_id)
    if ($order_details) {
        $stmt_pay = $pdo->prepare("SELECT payment_method FROM payment WHERE cust_id = ? ORDER BY payment_date DESC LIMIT 1");
        $stmt_pay->execute([$_SESSION['cust_id']]);
        $payment = $stmt_pay->fetch(PDO::FETCH_ASSOC);
        if ($payment) {
            $payment_method = ucwords(str_replace('_', ' ', $payment['payment_method']));
        }
    }
} catch (PDOException $e) {
    // Log error in production; for now, continue with basic info
    error_log("Order fetch error: " . $e->getMessage());
}

// Unset success session to prevent reuse
unset($_SESSION['order_success']);

// Variables for header (same as checkout)
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$cartCount = $_SESSION['cart_count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Order Confirmed | TenunLoka</title>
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
    /* Success-specific styles */
    .success-card {
      background: white;
      border-radius: 0.5rem;
      box-shadow: 0 4px 20px rgb(0 0 0 / 0.1);
      border: 2px solid var(--royal-yellow);
    }
    .success-icon {
      color: var(--royal-yellow);
      font-size: 4rem;
      animation: bounce 1s ease-in-out;
    }
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(-10px); }
      60% { transform: translateY(-5px); }
    }
    .accent-bg { background-color: var(--royal-yellow); }
    .accent-hover { background-color: var(--dark-yellow); }
    .primary-text { color: var(--rich-brown); }
    .primary-icon { color: var(--rich-brown); }
    /* Footer */
    footer {
      flex-shrink: 0;
      margin-top: auto;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  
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

        <!-- Profile Icon -->
        <a href="../ManageLogin/login.php" class="p-2 rounded-full hover:bg-yellow-600 transition" title="Profile / Login" aria-label="Profile or Login">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
        </a>
      </div>
    </div>
  </header>

  <div class="container mx-auto max-w-4xl px-6 py-8 flex-grow">
    <!-- Success Container -->
    <div class="success-card p-8 text-center">
      <!-- Success Icon and Title -->
      <div class="mb-6">
        <i class="fas fa-check-circle success-icon mb-4"></i>
        <h1 class="text-3xl font-bold playfair primary-text mb-2">Order Confirmed!</h1>
        <p class="text-lg text-gray-600">Thank you for your purchase. Your order has been placed successfully.</p>
      </div>

      <!-- Order Details Card -->
      <?php if ($order_details): ?>
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
          <h2 class="text-xl font-semibold primary-text mb-4 flex items-center justify-center">
            <i class="fas fa-receipt mr-2 primary-icon"></i>
            Order Details
          </h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
              <label class="font-medium text-gray-700">Order ID</label>
              <p class="font-semibold">#<?= str_pad($order_id, 6, '0', STR_PAD_LEFT) ?></p>
            </div>
            <div>
              <label class="font-medium text-gray-700">Order Date</label>
              <p><?= date('d M Y, g:i A', strtotime($order_details['order_date'])) ?></p>
            </div>
            <div>
              <label class="font-medium text-gray-700">Total Amount</label>
              <p class="font-semibold text-lg">RM <?= number_format($order_details['total_price'], 2) ?></p>
            </div>
            <div>
              <label class="font-medium text-gray-700">Payment Method</label>
              <p><?= htmlspecialchars($payment_method) ?></p>
            </div>
            <div class="md:col-span-2">
              <label class="font-medium text-gray-700">Status</label>
              <p class="font-semibold text-green-600">Pending (Processing)</p>
            </div>
            <?php if (!empty($order_details['address'])): ?>
              <div class="md:col-span-2">
                <label class="font-medium text-gray-700">Shipping Address</label>
                <p class="text-sm"><?= htmlspecialchars($order_details['address']) ?></p>
              </div>
            <?php endif; ?>
            <?php if (!empty($order_details['remarks'])): ?>
              <div class="md:col-span-2">
                <label class="font-medium text-gray-700">Remarks</label>
                <p class="text-sm italic"><?= htmlspecialchars($order_details['remarks']) ?></p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php else: ?>
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
          <p class="text-sm text-gray-600">Order #<?= str_pad($order_id, 6, '0', STR_PAD_LEFT) ?> - Details will be emailed to you shortly.</p>
        </div>
      <?php endif; ?>

      <!-- Action Buttons -->
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="../index.php" class="accent-bg hover:accent-hover text-gray-900 font-bold px-8 py-3 rounded-lg shadow-lg transition flex items-center justify-center">
          <i class="fas fa-shopping-bag mr-2"></i>
          Continue Shopping
        </a>
        <a href="../Customer/orders.php" class="bg-gray-600 hover:bg-gray-700 text-white font-bold px-8 py-3 rounded-lg shadow-lg transition flex items-center justify-center">
          <i class="fas fa-list mr-2"></i>
          View My Orders
        </a>
      </div>

      <!-- Additional Note -->
      <div class="mt-6 p-4 bg-light-yellow rounded-lg">
        <p class="text-sm text-gray-700">
          <i class="fas fa-info-circle mr-2"></i>
          You'll receive a confirmation email shortly. For any questions, contact us at support@tenunloka.com.
        </p>
      </div>
    </div>
  </div>

  <!-- Footer (same as checkout) -->
  <footer class="royal-gradient text-rich-brown py-6 select-none">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved. | Premium Malaysian Textiles
    </div>
  </footer>

</body>
</html>