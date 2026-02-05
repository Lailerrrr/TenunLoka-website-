<?php
session_start();

// Only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

// DB connection (adjust if you use config.php)
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Accept id either as 'id' or 'order_id'
$order_id = null;
if (!empty($_GET['id'])) {
    $order_id = (int) $_GET['id'];
} elseif (!empty($_GET['order_id'])) {
    $order_id = (int) $_GET['order_id'];
}

if (empty($order_id)) {
    die("No order selected.");
}

/* --------------------------
   Get order + customer info
   -------------------------- */
$sql = "SELECT 
            o.order_id,
            o.order_date,
            o.total_price,
            o.status,
            o.address,
            o.remarks,
            c.cust_name,
            c.cust_Email,
            c.cust_phoneNum
        FROM orders o
        JOIN customer c ON o.cust_id = c.cust_id
        WHERE o.order_id = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL prepare failed (order): " . $conn->error);
}
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found.");
}

/* --------------------------
   Get order items
   -------------------------- */
$sql_items = "SELECT p.product_name, oi.quantity, oi.subtotal
              FROM order_item oi
              JOIN product p ON oi.product_id = p.product_id
              WHERE oi.order_id = ?";

$stmt_items = $conn->prepare($sql_items);
if (!$stmt_items) {
    die("SQL prepare failed (items): " . $conn->error);
}
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();

/* compute summed items total for sanity check */
$items_total = 0;
$items = $result_items->fetch_all(MYSQLI_ASSOC);
foreach ($items as $it) {
    $items_total += floatval($it['subtotal']);
}
$stmt_items->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Order #<?= htmlspecialchars($order['order_id']) ?> — Details | TenunLoka Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root{
      --royal-yellow:#F5D042;
      --dark-yellow:#D4A418;
      --light-yellow:#FFF5D2;
      --rich-brown:#3A2D1C;
    }
    .status-badge{padding:.35rem .6rem;border-radius:9999px;font-weight:600;font-size:.85rem}
  </style>
</head>
<body class="bg-[var(--light-yellow)] min-h-screen text-[var(--rich-brown)] font-sans">

  <header class="bg-[var(--royal-yellow)] shadow-md">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <img src="/Tenunloka/logo baru.png" alt="TenunLoka" class="h-12">
        <div class="text-lg font-semibold">TenunLoka Admin</div>
      </div>
      <a href="../ManageOrder/admin_manage_orders.php" class="text-[var(--rich-brown)] bg-white px-3 py-2 rounded-md">← Back to Orders</a>
    </div>
  </header>

  <main class="container mx-auto px-6 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-6 border-l-4 border-[var(--royal-yellow)]">
      <div class="flex items-start justify-between mb-4">
        <div>
          <h1 class="text-2xl font-bold">Order #<?= htmlspecialchars($order['order_id']) ?></h1>
          <p class="text-sm text-gray-600">Placed: <?= htmlspecialchars(date("d M Y, h:i A", strtotime($order['order_date']))) ?></p>
        </div>

        <div class="text-right">
          <div class="text-sm text-gray-600 mb-2">Total</div>
          <div class="text-xl font-semibold">RM <?= number_format($order['total_price'], 2) ?></div>
          <?php
            $statusClass = match(strtolower($order['status'])) {
              'pending' => 'bg-yellow-200 text-yellow-800',
              'preparing' => 'bg-blue-200 text-blue-800',
              'shipped' => 'bg-purple-200 text-purple-800',
              'completed' => 'bg-green-200 text-green-800',
              'cancelled' => 'bg-red-200 text-red-800',
              default => 'bg-gray-200 text-gray-700',
            };
          ?>
          <div class="mt-2 status-badge <?= $statusClass ?>"><?= ucfirst($order['status']) ?></div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="p-4 bg-[var(--light-yellow)] rounded-lg">
          <h3 class="font-semibold mb-2">Customer</h3>
          <p><strong><?= htmlspecialchars($order['cust_name']) ?></strong></p>
          <p class="text-sm text-gray-600"><?= htmlspecialchars($order['cust_Email']) ?></p>
          <p class="text-sm text-gray-600">Phone: <?= htmlspecialchars($order['cust_phoneNum']) ?></p>
        </div>

        <div class="p-4 bg-[var(--light-yellow)] rounded-lg">
          <h3 class="font-semibold mb-2">Shipping & Remarks</h3>
          <p class="text-sm"><?= nl2br(htmlspecialchars($order['address'] ?: '-')) ?></p>
          <p class="text-sm mt-2"><strong>Remarks:</strong> <?= htmlspecialchars($order['remarks'] ?: '-') ?></p>
        </div>
      </div>

      <section class="mb-6">
        <h3 class="font-semibold mb-3">Ordered Items</h3>
        <div class="overflow-x-auto rounded-lg border border-gray-100">
          <table class="w-full text-sm">
            <thead class="bg-[var(--royal-yellow)]/40 text-[var(--rich-brown)]">
              <tr>
                <th class="px-4 py-3 text-left">Product</th>
                <th class="px-4 py-3 text-center">Qty</th>
                <th class="px-4 py-3 text-right">Subtotal (RM)</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($items) === 0): ?>
                <tr><td colspan="3" class="p-4 text-center text-gray-600">No items found for this order.</td></tr>
              <?php else: ?>
                <?php foreach ($items as $it): ?>
                  <tr class="border-t">
                    <td class="px-4 py-3"><?= htmlspecialchars($it['product_name']) ?></td>
                    <td class="px-4 py-3 text-center"><?= (int)$it['quantity'] ?></td>
                    <td class="px-4 py-3 text-right"><?= number_format($it['subtotal'], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
                <tr class="bg-[var(--light-yellow)] font-semibold">
                  <td colspan="2" class="px-4 py-3 text-right">Items total</td>
                  <td class="px-4 py-3 text-right">RM <?= number_format($items_total, 2) ?></td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
<section>
  <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-md">
    Delivery Charge: RM 10.00
  </div>

  <div class="mt-3 p-3 bg-green-50 border border-green-200 text-green-700 rounded-md">
    Total (including delivery): RM <?= number_format($items_total + 10, 2) ?>
  </div>
</section>


      <div class="flex justify-end gap-3">
        <a href="admin_manage_orders.php" class="px-4 py-2 rounded-md border border-gray-300">Back</a>
        <a href="../Home/homepage.php" class="px-4 py-2 rounded-md bg-[var(--royal-yellow)] text-[var(--rich-brown)]">Home</a>
      </div>
    </div>
  </main>



</body>
</html>

<?php
// close connection
$conn->close();
?>
