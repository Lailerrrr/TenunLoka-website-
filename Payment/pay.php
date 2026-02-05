<?php
require_once '../config.php';

// Check if customer is logged in
if (!isset($_SESSION['cust_id'])) {
    header('Location: ../ManageLogin/login.php');
    exit;
}

$cust_id = $_SESSION['cust_id'];

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Read total from POST or calculate from session cart
$total = $_POST['total'] ?? calculateCartTotal($pdo);
$delivery_fee = 10.00;
$grand_total = $total + $delivery_fee;

// Validate total matches cart (security)
if ($total != calculateCartTotal($pdo)) {
    die('Invalid cart total. Please go back to cart.');
}

// Fetch customer details for display (optional)
$stmt = $pdo->prepare("SELECT cust_name, cust_Email FROM customer WHERE cust_id = ?");
$stmt->execute([$cust_id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

// Fix variables for header
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$cartCount = $_SESSION['cart_count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Secure Checkout | TenunLoka</title>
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
    .accent-bg { background-color: var(--royal-yellow); }
    .accent-hover { background-color: var(--dark-yellow); }
    .primary-text { color: var(--rich-brown); }
    .primary-icon { color: var(--dark-yellow); }
    .accent-icon { color: var(--royal-yellow); }
  </style>
</head>
<body class="min-h-screen flex flex-col">

 <!-- Header -->
  <header class="royal-gradient shadow-lg">
    <div class="container mx-auto px-4 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-2">
          <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-14" />
          <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka</span>
        </div>

        <div class="hidden md:flex items-center space-x-8">
          <a href="../Home/collection.php" class="nav-item text-white font-medium px-2 py-2">Collections</a>
          <a href="../Home/visitors.php" class="nav-item text-white font-medium px-2 py-2">Gallery</a>
          <a href="../Home/about.php" class="nav-item text-white font-medium px-2 py-2">About</a>
        </div>

        <div class="flex items-center space-x-4">
          <!-- Search Form -->
          <form action="action_page.php" method="GET" class="relative">
            <input type="text" name="search" placeholder="Search..." class="pl-3 pr-10 py-1 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 text-sm" />
            <button type="submit" class="absolute right-1 top-1/2 transform -translate-y-1/2 p-1.5 rounded-full bg-yellow-500 hover:bg-yellow-600 text-white text-sm transition">
              <i class="fa fa-search"></i>
            </button>
          </form>

          <!-- Cart Icon -->
          <a href="../Cart/cart.php" class="relative p-2 rounded-full hover:bg-yellow-600" title="View Cart">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
          </a>

          <!-- User Icon -->
          <a href="../ManageLogin/login.php" class="p-2 rounded-full hover:bg-yellow-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </header>

  <div class="container mx-auto max-w-4xl px-6 py-10 flex-grow">
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
      
      <!-- Header Section -->
      <div class="royal-gradient p-6 text-white">
        <h1 class="text-3xl font-semibold flex items-center gap-3">
          <i class="fas fa-lock text-2xl"></i> Secure Checkout
        </h1>
        <?php if ($customer): ?>
          <p class="mt-1 text-sm">Welcome back, <span class="font-semibold"><?= htmlspecialchars($customer['cust_name']) ?></span>.</p>
        <?php endif; ?>
      </div>

      <form action="process_payment.php" method="post" class="p-8 space-y-8">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="cust_id" value="<?= $cust_id ?>">

        <!-- Order Summary -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
          <h2 class="text-lg font-semibold primary-text mb-4 flex items-center">
            <i class="fas fa-receipt mr-2 primary-icon"></i> Order Summary
          </h2>
          <div class="space-y-3">
            <div class="flex justify-between text-gray-700">
              <span>Subtotal</span>
              <span>RM <?= number_format($total, 2) ?></span>
            </div>
            <div class="flex justify-between text-gray-700">
              <span>Delivery Fee</span>
              <span>RM <?= number_format($delivery_fee, 2) ?></span>
            </div>
            <hr class="my-2 border-gray-300">
            <div class="flex justify-between font-bold text-lg text-[var(--dark-yellow)]">
              <span>Grand Total</span>
              <span>RM <?= number_format($grand_total, 2) ?></span>
            </div>
          </div>
          <input type="hidden" name="total" value="<?= $grand_total ?>">
        </div>

        <!-- Shipping -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
          <h2 class="text-lg font-semibold primary-text mb-4 flex items-center">
            <i class="fas fa-map-marker-alt mr-2 primary-icon"></i> Shipping Details
          </h2>
          <textarea name="address" rows="4" required placeholder="Enter your complete address including postcode and city..."
            class="w-full border border-gray-300 rounded-lg p-4 focus:outline-none focus:ring-2 focus:ring-[color:var(--royal-yellow)] focus:border-transparent resize-none"></textarea>
        </div>

        <!-- Additional Info -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
          <h2 class="text-lg font-semibold primary-text mb-4 flex items-center">
            <i class="fas fa-sticky-note mr-2 primary-icon"></i> Additional Information
          </h2>
          <textarea name="remarks" rows="3" placeholder="Any special instructions for your order..."
            class="w-full border border-gray-300 rounded-lg p-4 focus:outline-none focus:ring-2 focus:ring-[color:var(--royal-yellow)] focus:border-transparent resize-none"></textarea>
        </div>

        <!-- Payment Method -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
          <h2 class="text-lg font-semibold primary-text mb-4 flex items-center">
            <i class="fas fa-credit-card mr-2 primary-icon"></i> Payment Method <span class="text-red-500">*</span>
          </h2>
          <div class="relative">
            <select name="payment_method" required
              class="w-full border border-gray-300 rounded-lg p-4 pr-10 focus:outline-none focus:ring-2 focus:ring-[color:var(--royal-yellow)] focus:border-transparent appearance-none bg-white">
              <option value="">Select a payment method</option>
              <option value="online_banking">Online Banking (Maybank, CIMB, etc.)</option>
              <option value="credit_card">Credit/Debit Card (Visa, Mastercard)</option>
              <option value="cod">Cash on Delivery</option>
            </select>
            <i class="fas fa-chevron-down absolute right-4 top-5 text-gray-400 pointer-events-none"></i>
          </div>
        </div>

        <!-- Submit -->
        <div class="pt-6 border-t border-gray-200">
          <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0">
            <div class="text-sm text-gray-600 flex items-center">
              <i class="fas fa-shield-alt mr-2 text-[var(--dark-yellow)]"></i>
              Your payment is encrypted and secure.
            </div>
            <button type="submit"
              class="w-full sm:w-auto accent-bg hover:accent-hover text-gray-900 font-bold px-8 py-4 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center">
              <i class="fas fa-arrow-right mr-2"></i> Place Secure Order
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
 <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10 select-none">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
    </div>
  </footer>
</body>
</html>
