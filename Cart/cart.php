<?php
session_start();
$con = new mysqli("localhost", "root", "", "tenunloka");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

/* -------------------------
   Handle Add to Cart (POST)
-------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $pid = (int)$_POST['product_id'];

    // Jika cart kosong, initialize
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Tambah quantity kalau dah ada
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]++;
    } else {
        $_SESSION['cart'][$pid] = 1;
    }

    // Redirect supaya tak resubmit bila refresh
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

/* -------------------------
   Fetch product details
-------------------------- */
$items = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(",", array_keys($cart));
    $result = $con->query("SELECT product_id, product_name, price, image 
                           FROM product WHERE product_id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $pid = $row['product_id'];
        $qty = $cart[$pid];
        $subtotal = $row['price'] * $qty;
        $total += $subtotal;

        $items[] = [
            'id' => $pid,
            'name' => $row['product_name'],
            'price' => $row['price'],
            'image' => $row['image'],
            'qty' => $qty,
            'subtotal' => $subtotal
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TenunLoka - My Cart</title>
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
      display: flex;
      flex-direction: column;
      min-height: 100vh; /* 👈 makes footer stay at bottom */
    }

    main {
      flex: 1; /* 👈 pushes footer down */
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
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
</head>

<body>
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
    <a 
      href="../Home/homepage.php" 
      @click="open = false"
      class="block px-4 py-2 text-sm text-[var(--rich-brown)] hover:bg-[var(--light-yellow)] transition"
    >
      Logout
    </a>
  </div>
</div>
  </header>

  <!-- Main Content -->
  <main class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6 border-b border-yellow-400 pb-3 playfair">Shopping Cart</h1>

    <?php if (empty($items)): ?>
      <p class="text-gray-600 text-lg">
        Your cart is empty. 
        <a href="action_page.php" class="text-yellow-600 font-semibold hover:underline">Continue shopping</a>
      </p>
    <?php else: ?>
      <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-yellow-400 text-white">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wider">Product</th>
              <th class="px-6 py-3 text-right text-sm font-semibold uppercase tracking-wider">Price</th>
              <th class="px-6 py-3 text-center text-sm font-semibold uppercase tracking-wider">Quantity</th>
              <th class="px-6 py-3 text-right text-sm font-semibold uppercase tracking-wider">Subtotal</th>
              <th class="px-6 py-3 text-center text-sm font-semibold uppercase tracking-wider">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach ($items as $item): ?>
              <tr>
                <td class="px-6 py-4 flex items-center space-x-4">
                  <img src="../Product/uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="h-16 w-16 object-cover rounded-md border border-gray-300" />
                  <span class="text-gray-800 font-medium"><?= htmlspecialchars($item['name']) ?></span>
                </td>
                <td class="px-6 py-4 text-right font-medium text-gray-700">RM <?= number_format($item['price'], 2) ?></td>
                <td class="px-6 py-4 text-center text-gray-700"><?= $item['qty'] ?></td>
                <td class="px-6 py-4 text-right font-semibold text-gray-900">RM <?= number_format($item['subtotal'], 2) ?></td>
                <td class="px-6 py-4 text-center">
                  <a href="remove_from_cart.php?id=<?= $item['id'] ?>" class="text-red-600 hover:text-red-800 font-semibold transition">Remove</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="mt-6 flex justify-end items-center space-x-6">
        <div class="text-right">
          <p class="text-xl font-semibold text-gray-900">Total</p>
          <p class="text-2xl font-bold text-yellow-600">RM <?= number_format($total, 2) ?></p>
        </div>
        <form action="../Payment/pay.php" method="post">
          <input type="hidden" name="total" value="<?= $total ?>">
          <button type="submit" class="inline-block bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-6 py-3 rounded-md shadow-md transition">
            Proceed to Checkout
          </button>
        </form>
      </div>
    <?php endif; ?>
  </main>

  <!-- Footer -->
  <footer class="bg-[#F5D042] text-[var(--rich-brown)] py-6 mt-auto">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
    </div>
  </footer>
</body>
</html>
