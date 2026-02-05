<?php
session_start();

// Allow only customers
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

// Ensure session variables exist
$cust_id   = $_SESSION['id'] ?? 0;
$custName  = $_SESSION['name'] ?? 'Customer';
$custRole  = $_SESSION['role'] ?? 'Customer';

// DB connection
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* -------------------------
   Define $searchTerm
-------------------------- */
$searchTerm = trim($_GET['search'] ?? '');

/* -------------------------
   Cart count from session
-------------------------- */
$cartCount = array_sum($_SESSION['cart'] ?? []);

/* -------------------------
   Fetch products (approved)
-------------------------- */
$sql = "SELECT product_id, product_name, price, image 
        FROM product 
        WHERE status='approved'
        ORDER BY product_id DESC";
$result = $conn->query($sql);

/* -------------------------
   Image path settings
   Adjust $WEB_UPLOADS_BASE if your public URL path differs
-------------------------- */
$WEB_UPLOADS_BASE = '/TenunLoka/Product/uploads'; // public URL base
$FS_UPLOADS_DIR = realpath(__DIR__ . '/../Product/uploads'); // server filesystem path (optional)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Customer Dashboard | TenunLoka</title>
  <script src="https://cdn.tailwindcss.com"></script>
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
    /* Product card */
    .product-card {
      background: white;
      border-radius: 0.5rem;
      box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
      display: flex;
      flex-direction: column;
      transition: box-shadow 0.3s ease;
      overflow: hidden;
    }
    .product-card:hover {
      box-shadow: 0 6px 20px rgb(0 0 0 / 0.15);
    }
    .product-image-wrapper {
      background: #f9f9f9;
      height: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }
    .product-image-wrapper img {
      max-height: 100%;
      max-width: 100%;
      object-fit: contain;
      transition: transform 0.3s ease;
    }
    .product-card:hover .product-image-wrapper img {
      transform: scale(1.05);
    }
    .product-info {
      padding: 1rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .product-name {
      font-weight: 600;
      font-size: 1rem;
      margin-bottom: 0.5rem;
      min-height: 2.5rem; /* to keep consistent height */
      color: var(--rich-brown);
    }
    .product-price {
      color: var(--royal-yellow);
      font-weight: 700;
      font-size: 1.125rem;
      margin-bottom: 1rem;
    }
    .add-to-cart-btn {
      background-color: var(--royal-yellow);
      color: var(--rich-brown);
      font-weight: 600;
      padding: 0.5rem 0;
      border-radius: 0.375rem;
      text-align: center;
      cursor: pointer;
      border: none;
      transition: background-color 0.3s ease;
      width: 100%;
    }
    .add-to-cart-btn:hover {
      background-color: var(--dark-yellow);
      color: white;
    }
    /* Quick order status cards */
    .status-card {
      background: white;
      border-radius: 0.5rem;
      box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
      padding: 1.5rem 0;
      font-weight: 700;
      color: var(--royal-yellow);
      cursor: pointer;
      transition: background-color 0.3s ease, color 0.3s ease;
      user-select: none;
    }
    .status-card:hover {
      background-color: var(--royal-yellow);
      color: var(--rich-brown);
      box-shadow: 0 6px 20px rgb(0 0 0 / 0.15);
    }
    /* Footer */
    footer {
      flex-shrink: 0;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- Top Navigation -->
<header class="royal-gradient shadow-md">
  <div class="container mx-auto px-6 py-3 flex items-center justify-between space-x-6">
    
    <!-- Logo -->
    <div class="flex items-center space-x-3">
      <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-12">
      <span class="text-3xl font-semibold text-white playfair select-none">TenunLoka</span>
    </div>

    <!-- Search Form -->
    <form action="" method="GET" 
      class="relative flex-1 max-w-md flex justify-center">
      <div class="relative w-full">
        <input 
          type="text" 
          name="search" 
          placeholder="Search products..." 
          class="w-full h-11 pl-4 pr-11 rounded-full border border-gray-300 
                 focus:outline-none focus:ring-2 focus:ring-yellow-400 
                 focus:border-yellow-400 text-sm transition shadow-sm"
          value="<?= htmlspecialchars($searchTerm) ?>"
        >
        <button 
          type="submit" 
          class="absolute right-1.5 top-1/2 transform -translate-y-1/2 
                 h-8 w-8 flex items-center justify-center rounded-full 
                 bg-yellow-500 hover:bg-yellow-600 text-white transition"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
        </button>
      </div>
    </form>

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
        <a href="../ManageLogin/logout.php"
          class="flex items-center p-3 hover:bg-yellow-50 text-red-600 transition">
          <svg class="w-5 h-5 mr-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2"
              viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" />
          </svg>
          Logout
        </a>
      </div>
    </div>

  </div>
</header>


  <!-- Welcome Banner -->
  <section class="bg-white shadow-md p-8 text-center max-w-5xl mx-auto mt-8 rounded-lg">
    <h1 class="text-3xl font-semibold mb-2">Hi, <?= htmlspecialchars($custName) ?></h1>
    <p class="text-gray-700 text-lg">Welcome back! Let’s continue shopping.</p>
  </section>

<!-- Customer Quick Access (Centered Version) -->
<section class="container mx-auto px-6 mt-10 max-w-5xl text-center">
  <h2 class="text-2xl font-semibold text-yellow-700 mb-6">Quick Access</h2>

  <div class="flex flex-wrap justify-center gap-6">
    <!-- My Orders -->
    <a href="../Customer/orders.php"
      class="flex flex-col items-center justify-center w-40 h-40 bg-yellow-50 rounded-lg shadow hover:shadow-lg transition">
      <svg xmlns="http://www.w3.org/2000/svg"
        class="h-10 w-10 mb-3 text-yellow-500"
        fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
      </svg>
      <span class="text-yellow-700 font-semibold text-lg">My Orders</span>
    </a>

    <!-- My Cart -->
    <a href="../Cart/cart.php" class="relative flex flex-col items-center justify-center w-40 h-40 bg-yellow-50 rounded-lg shadow hover:shadow-lg transition">
  
  <!-- Cart icon -->
  <svg xmlns="http://www.w3.org/2000/svg" 
       class="h-10 w-10 mb-3 text-yellow-500" 
       fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18l-2 13H5L3 3z" />
  </svg>

  <!-- Cart label -->
  <span class="text-yellow-700 font-semibold text-lg">My Cart</span>

  <!-- Cart count badge -->
  <?php if (!empty($cartCount) && $cartCount > 0): ?>
    <span class="absolute top-4 right-8 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center cart-badge">
      <?= $cartCount ?>
    </span>
  <?php endif; ?>

</a>


    <!-- My Profile -->
    <a href="../ManageLogin/editProfile.php"
      class="flex flex-col items-center justify-center w-40 h-40 bg-yellow-50 rounded-lg shadow hover:shadow-lg transition">
      <svg xmlns="http://www.w3.org/2000/svg"
        class="h-10 w-10 mb-3 text-yellow-500"
        fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 7.292M16 21v-2a4 4 0 00-8 0v2" />
      </svg>
      <span class="text-yellow-700 font-semibold text-lg">My Profile</span>
    </a>
  </div>
</section>



<!-- Recommended Products -->
<section class="container mx-auto px-6 mt-12 max-w-6xl flex-grow">
  <h2 class="text-2xl font-semibold mb-6">Recommended for You</h2>
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-card bg-white shadow-md rounded-lg p-4 flex flex-col">
          <div class="product-image-wrapper mb-3">
            <?php
              // Determine image source. Use absolute web path /TenunLoka/Product/uploads/<filename>
              $imgSrc = '';
              if (!empty($row['image'])) {
                  // If DB contains a full http(s) URL, use it directly
                  if (strpos($row['image'], 'http://') === 0 || strpos($row['image'], 'https://') === 0) {
                      $imgSrc = $row['image'];
                  } else {
                      // URL-encode filename so spaces and special chars don't break the URL
                      $imgSrc = rtrim($WEB_UPLOADS_BASE, '/') . '/' . rawurlencode($row['image']);
                  }
              }
            ?>

            <?php if (!empty($imgSrc)): ?>
              <img src="<?= htmlspecialchars($imgSrc) ?>" 
                   alt="<?= htmlspecialchars($row['product_name']) ?>" 
                   loading="lazy"
                   decoding="async"
                   class="w-full h-48 object-cover rounded">
            <?php else: ?>
              <span class="text-gray-400">No Image</span>
            <?php endif; ?>
          </div>
          <div class="product-info flex-grow">
            <p class="product-name font-semibold"><?= htmlspecialchars($row['product_name']) ?></p>
            <p class="product-price text-yellow-600 font-bold mb-3">RM <?= number_format($row['price'], 2) ?></p>

            <!-- View Details button -->
            <a href="../Product/productDetails.php?id=<?= (int)$row['product_id'] ?>" 
               class="block w-full text-center bg-blue-500 hover:bg-blue-600 text-white py-2 rounded mb-2 transition">
              View Details
            </a>

            <!-- Add to Cart button -->
            <form method="post" action="../Cart/cart.php">
              <input type="hidden" name="product_id" value="<?= (int)$row['product_id'] ?>">
              <input type="hidden" name="product_name" value="<?= htmlspecialchars($row['product_name']) ?>">
              <input type="hidden" name="product_price" value="<?= htmlspecialchars($row['price']) ?>">
              <input type="hidden" name="product_image" value="<?= htmlspecialchars($row['image']) ?>">
              <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-rich-brown font-semibold py-2 rounded transition">
                Add to Cart
              </button>
            </form>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-gray-600 col-span-full text-center">No products available.</p>
    <?php endif; ?>
  </div>
</section>


  <!-- Footer -->
  <footer class="bg-[#F5D042] text-rich-brown py-6 mt-16">
    <div class="container mx-auto text-center text-sm max-w-5xl select-none">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved. 
    </div>
  </footer>
</body>
</html>
<?php $conn->close(); ?>
