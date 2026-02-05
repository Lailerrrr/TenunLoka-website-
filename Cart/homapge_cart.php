<?php
session_start();
$con = new mysqli("localhost", "root", "", "tenunloka");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// ✅ Check if user logged in
if (!isset($_SESSION['user_id'])) {
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>TenunLoka - Please Login</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            @import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap");
            body {
                font-family: "Poppins", sans-serif;
                background: linear-gradient(135deg, #8b4513 0%, #daa520 50%, #ffd700 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                color: #3A2D1C;
            }
            .box {
                background: #fff;
                padding: 40px 30px;
                border-radius: 16px;
                text-align: center;
                box-shadow: 0 6px 25px rgba(0, 0, 0, 0.25);
                width: 90%;
                max-width: 400px;
            }
            h1 {
                font-family: "Playfair Display", serif;
                font-size: 26px;
                color: #8b4513;
                margin-bottom: 20px;
            }
            a {
                background: linear-gradient(135deg, #ffd700, #daa520);
                color: #5a3b18;
                padding: 10px 20px;
                border-radius: 10px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s ease;
                display: inline-block;
                margin-top: 10px;
            }
            a:hover {
                background: linear-gradient(135deg, #ffce00, #b8890f);
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body>
        <div class="box">
            <h1>Login Required</h1>
            <p class="text-gray-700 mb-4">Please login first to view your cart.</p>
            <a href="../ManageLogin/login.php">Go to Login</a>
        </div>
    </body>
    </html>';
    exit;
}

/* ------------------------- Handle Add to Cart -------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $pid = (int)$_POST['product_id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]++;
    } else {
        $_SESSION['cart'][$pid] = 1;
    }

    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

/* ------------------------- Fetch product details -------------------------- */
$items = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(",", array_keys($cart));
    $result = $con->query("SELECT product_id, product_name, price, image FROM product WHERE product_id IN ($ids)");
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
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@400;500&display=swap');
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
  min-height: 100vh;
}
main { flex: 1; }
.playfair { font-family: 'Playfair Display', serif; }
.royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
</style>
</head>

<body>
<!-- Header -->
<header class="royal-gradient shadow-lg">
  <div class="container mx-auto px-4 py-4 flex items-center justify-between">
    <div class="flex items-center space-x-2">
      <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-14" />
      <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka</span>
    </div>
  </div>
</header>

<!-- Main Content -->
<main class="container mx-auto p-6">
  <h1 class="text-3xl font-bold mb-6 border-b border-yellow-400 pb-3 playfair">Shopping Cart</h1>

  <?php if (empty($items)): ?>
    <p class="text-gray-600 text-lg">Your cart is empty. 
      <a href="../Home/collection.php" class="text-yellow-600 font-semibold hover:underline">Continue shopping</a>
    </p>
  <?php else: ?>
  <div class="overflow-x-auto bg-white rounded-lg shadow-md">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-yellow-400 text-white">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wider">Product</th>
          <th class="px-6 py-3 text-right text-sm font-semibold uppercase tracking-wider">Price</th>
          <th class="px-6 py-3 text-center text-sm font-semibold uppercase tracking-wider">Qty</th>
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
<footer class="bg-[#F5D042] text-[var(--rich-brown)] py-6 mt-auto text-center text-sm">
  &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
</footer>
</body>
</html>
