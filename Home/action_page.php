<?php
session_start();

/* -------------------------
   DB CONNECTION
-------------------------- */
$con = new mysqli("localhost", "root", "", "tenunloka");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

/* -------------------------
   SEARCH TERM + QUERY
-------------------------- */
$searchTerm = trim($_GET['search'] ?? $_POST['search'] ?? '');
$imageBase  = "../Product/uploads/";

if ($searchTerm !== '') {
    $stmt = $con->prepare("
        SELECT product_id, product_name, category, price, image
        FROM product
        WHERE status = 'approved' AND product_name LIKE ?
        ORDER BY product_id DESC
    ");
    $likeTerm = "%{$searchTerm}%";
    $stmt->bind_param("s", $likeTerm);
} else {
    $stmt = $con->prepare("
        SELECT product_id, product_name, category, price, image
        FROM product
        WHERE status = 'approved'
        ORDER BY product_id DESC
    ");
}

$stmt->execute();
$result = $stmt->get_result();
$total  = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TenunLoka — Products</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --royal-yellow:#F5D042; --dark-yellow:#D4A418; --light-yellow:#FFF5D2; --rich-brown:#3A2D1C; }
    body { font-family: 'Poppins', sans-serif; background-color:#FFF9EA; color:var(--rich-brown); }
    .playfair { font-family: 'Playfair Display', serif; }
    .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- Header / Navbar -->
  <header class="royal-gradient shadow-lg">
    <div class="container mx-auto px-4 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <img src="/Tenunloka/logo_tenun.png" alt="TenunLoka Logo" class="h-14">
          <span class="text-2xl font-semibold text-white playfair">TenunLoka</span>
        </div>

        <!-- Search Form -->
        <div class="ml-auto">
          <form action="action_page.php" method="GET" class="flex">
            <input 
              type="text" 
              name="search" 
              placeholder="Search..." 
              value="<?= htmlspecialchars($searchTerm) ?>"
              class="pl-3 pr-3 py-2 rounded-l-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 text-sm w-64"
            >
            <button 
              type="submit" 
              class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-r-md transition"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
              </svg>
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <!-- Main -->
  <main class="container mx-auto px-4 py-8 flex-1">
    <?php if ($searchTerm !== ''): ?>
      <h2 class="text-xl md:text-2xl font-semibold mb-6 playfair">
        Search results for ‘<?= htmlspecialchars($searchTerm) ?>’
        <span class="text-sm md:text-base font-normal text-gray-600">(<?= (int)$total ?>)</span>
      </h2>
    <?php else: ?>
      <h2 class="text-xl md:text-2xl font-semibold mb-6 playfair">All Products
        <span class="text-sm md:text-base font-normal text-gray-600">(<?= (int)$total ?>)</span>
      </h2>
    <?php endif; ?>

    <?php if ($total > 0): ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition flex flex-col">
            <div class="flex justify-center items-center h-56 bg-white">
              <?php if (!empty($row['image'])): ?>
                <img
                  src="<?= $imageBase . htmlspecialchars($row['image']) ?>"
                  alt="<?= htmlspecialchars($row['product_name']) ?>"
                  class="max-h-56 object-contain"
                >
              <?php else: ?>
                <span class="text-gray-400">No Image</span>
              <?php endif; ?>
            </div>

            <div class="p-4 text-center">
              <h3 class="playfair text-lg font-bold mb-1">
                <?= htmlspecialchars($row['product_name']) ?>
              </h3>
              <p class="text-sm text-gray-600 mb-2">
                <?= htmlspecialchars($row['category']) ?>
              </p>
              <p class="text-yellow-700 font-semibold text-lg mb-3">
                RM <?= number_format((float)$row['price'], 2) ?>
              </p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="text-center text-gray-700">No products found.</p>
    <?php endif; ?>
  </main>

  <!-- Footer -->
  <footer class="bg-[#F5D042] text-rich-brown py-6">
    <div class="container mx-auto text-center text-sm">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
    </div>
  </footer>

</body>
</html>
<?php
$stmt->close();
$con->close();
?>
