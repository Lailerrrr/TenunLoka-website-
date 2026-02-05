<?php
session_start();

// Allow only staff
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

// Session variables
$staff_id = $_SESSION['staff_id'] ?? 0;
$staffName = $_SESSION['name'] ?? "Staff";

// DB connection
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// --- Fetch staff's products ---
$stmt = $conn->prepare("SELECT * FROM product WHERE staff_id=? ORDER BY product_id DESC");
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Manage Products | TenunLoka</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap');
  :root { --royal-yellow:#F5D042; --dark-yellow:#D4A418; --light-yellow:#FFF5D2; --rich-brown:#3A2D1C; }
  body { font-family: 'Poppins', sans-serif; background-color: #FFF9EA; color: var(--rich-brown); }
  .playfair { font-family: 'Playfair Display', serif; }
  .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
  .sidebar-item:hover { background-color: var(--light-yellow); }
  .sidebar-item { transition: background-color 0.3s; }
  .sidebar-item.active { background-color: var(--light-yellow); font-weight: 600; }
  .footer { background-color: var(--royal-yellow); color: var(--rich-brown); width: 100%; }
  .card { background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
  .success-banner { background-color: #D4EDDA; border: 1px solid #C3E6CB; color: #155724; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
  img.product-img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; }
</style>
</head>
<body class="flex flex-col min-h-screen">

<!-- Header -->
<header class="royal-gradient shadow-lg">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <div class="flex items-center space-x-3">
      <img src="/Tenunloka/logo baru.png" alt="Logo" class="h-14">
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
            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 6.196a9 9 0 01-13.758 11.608z" />
            </svg>
            Profile
          </a>
        </li>
        <li>
          <a href="staffProduct.php" class="sidebar-item active flex items-center p-2 rounded-lg">
            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13" />
            </svg>
            Manage Products
          </a>
        </li>
        <li>
          <a href="../ManageOrder/ViewOrders.php" class="sidebar-item flex items-center p-2 rounded-lg">
            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
            </svg>
            View Orders
          </a>
        </li>
        <li>
          <a href="../Payment/staff_payments.php" class="sidebar-item flex items-center p-2 rounded-lg">
            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c1.38 0 2.5-1.12 2.5-2.5S13.38 3 12 3 9.5 4.12 9.5 5.5 10.62 8 12 8zM12 14v8m0 0H6m6 0h6" />
            </svg>
            Payment List
          </a>
        </li>
        <li>
          <a href="../ManageLogin/logout.php" class="sidebar-item flex items-center p-2 rounded-lg text-red-600">
            <svg class="w-5 h-5 mr-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" />
            </svg>
            Logout
          </a>
        </li>
      </ul>
    </nav>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 container mx-auto px-6 py-6">

    <!-- Success Message -->
    <div class="success-banner flex items-center">
      <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
      </svg>
      <div>
        <strong>✓ Product Added Successfully!</strong>
        <p>Your product has been submitted and is pending admin approval.</p>
      </div>
    </div>

    <!-- Product List -->
    <div class="card">
      <h2 class="text-2xl font-semibold mb-4 playfair">Your Products</h2>
      <div class="flex gap-3 mb-6">
        <a href="staffProduct.php" class="bg-yellow-500 text-white px-4 py-2 rounded font-medium hover:bg-yellow-600">Add New Product</a>
        <a href="../Product/staffProduct.php" class="bg-gray-500 text-white px-4 py-2 rounded font-medium hover:bg-gray-600">Back to Form</a>
      </div>

      <?php if (count($products) > 0): ?>
        <div class="overflow-x-auto">
          <table class="w-full border-collapse border text-sm">
            <thead>
              <tr class="bg-gray-200">
                <th class="border p-3 text-left">ID</th>
                <th class="border p-3 text-left">Name</th>
                <th class="border p-3 text-left">Category</th>
                <th class="border p-3 text-left">Price</th>
                <th class="border p-3 text-left">Quantity</th>
                <th class="border p-3 text-left">Image</th>
                <th class="border p-3 text-left">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $p): ?>
              <tr class="hover:bg-gray-50">
                <td class="border p-3"><?= $p['product_id'] ?></td>
                <td class="border p-3 font-medium"><?= htmlspecialchars($p['product_name']) ?></td>
                <td class="border p-3"><?= htmlspecialchars($p['category']) ?></td>
                <td class="border p-3">RM <?= number_format($p['price'], 2) ?></td>
                <td class="border p-3"><?= $p['quantity'] ?> units</td>
                <td class="border p-3">
                  <?php if (!empty($p['image']) && file_exists(__DIR__.'/uploads/'.$p['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['product_name']) ?>" class="product-img">
                  <?php else: ?>
                    <span class="text-gray-400 text-sm">No Image</span>
                  <?php endif; ?>
                </td>
                <td class="border p-3">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold 
                    <?= $p['status'] === 'approved' ? 'bg-green-100 text-green-800' : ($p['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                    <?= ucfirst($p['status']) ?>
                  </span>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="text-gray-500 text-center py-8">No products yet. Add your first product to get started!</p>
      <?php endif; ?>
    </div>

  </div>
</div>

<!-- Footer -->
<footer class="footer py-6 mt-auto">
  <div class="container mx-auto text-center text-sm">
    &copy; 2025 TenunLoka. All rights reserved.
  </div>
</footer>

</body>
</html>