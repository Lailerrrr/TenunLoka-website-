<?php
session_start();
require_once '../config.php'; // adjust path if needed

// ✅ Use correct session variable names
$staff_id = $_SESSION['staff_id'] ?? null;
$staff_name = $_SESSION['staff_name'] ?? 'Staff';

// Redirect if not logged in
if (!$staff_id) {
  header("Location: ../ManageLogin/login.php");
  exit;
}

// ✅ Ensure connection exists
if (!isset($conn)) {
  $conn = new mysqli("localhost", "root", "", "tenunloka");
  if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
  }
}

// ✅ Query staff-related or unassigned payments
$sql = "
  SELECT p.payment_id, p.amount, p.payment_date, p.payment_method, 
         p.staff_id, c.cust_name, c.cust_email
  FROM payment p
  JOIN customer c ON p.cust_id = c.cust_id
  WHERE p.staff_id = ? OR p.staff_id IS NULL
  ORDER BY p.payment_date DESC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
  die('SQL prepare failed: ' . $conn->error);
}
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Staff Payment Management | TenunLoka</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap');
  :root {
    --royal-yellow: #F5D042;
    --dark-yellow: #D4A418;
    --light-yellow: #FFF5D2;
    --rich-brown: #3A2D1C;
  }
  body { font-family: 'Poppins', sans-serif; background-color: #FFF9EA; color: var(--rich-brown); }
  .playfair { font-family: 'Playfair Display', serif; }
  .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
  .sidebar-item:hover { background-color: var(--light-yellow); }
  .sidebar-item.active { background-color: var(--light-yellow); font-weight: 600; }
  .card { background-color: white; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); padding: 20px; }
</style>
</head>
<body class="flex flex-col min-h-screen">

<!-- Header -->
<header class="royal-gradient shadow-md">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <div class="flex items-center space-x-3">
      <img src="/Tenunloka/logo baru.png" alt="Logo" class="h-14">
      <span class="text-2xl font-semibold text-white playfair tracking-wide">TenunLoka Staff</span>
    </div>
    <div class="text-white font-medium text-lg">
      Welcome, <span class="font-semibold"><?= htmlspecialchars($staff_name) ?></span> 👋
    </div>
  </div>
</header>

<!-- Main Layout -->
<div class="flex flex-1">
  <!-- Sidebar -->
  <aside class="w-64 bg-white border-r border-gray-200 shadow-lg">
    <nav class="p-6">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h2>
      <ul class="space-y-3 text-gray-700 text-sm font-medium">
        <li><a href="../ManageLogin/editProfile.php" class="sidebar-item flex items-center p-2 rounded-lg"><svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 6.196a9 9 0 01-13.758 11.608z"/></svg>Profile</a></li>
        <li><a href="../Product/staffProduct.php" class="sidebar-item flex items-center p-2 rounded-lg"><svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13"/></svg>Manage Products</a></li>
        <li><a href="../ManageOrder/viewOrders.php" class="sidebar-item flex items-center p-2 rounded-lg"><svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18"/></svg>View Orders</a></li>
        <li><a href="../Payment/staff_payments.php" class="sidebar-item flex items-center p-2 rounded-lg active"><svg class="w-5 h-5 mr-3 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c1.38 0 2.5-1.12 2.5-2.5S13.38 3 12 3 9.5 4.12 9.5 5.5 10.62 8 12 8zM12 14v8m0 0H6m6 0h6"/></svg>Payment List</a></li>
        <a href="../ManageLogin/logout.php"
   class="sidebar-item flex items-center p-2 rounded-lg text-red-600">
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
  <main class="flex-1 bg-[#FFF9EA] p-10">
    <div class="card">
      <div class="flex justify-between items-center border-b border-yellow-400 pb-3 mb-4">
        <h1 class="text-2xl font-semibold playfair text-[var(--rich-brown)]">Customer Payment Records</h1>
       
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full border border-yellow-400 rounded-lg text-sm text-left">
          <thead class="bg-[var(--royal-yellow)] text-[var(--rich-brown)] uppercase font-semibold">
            <tr>
              <th class="px-4 py-3 border">Payment ID</th>
              <th class="px-4 py-3 border">Customer Name</th>
              <th class="px-4 py-3 border">Email</th>
              <th class="px-4 py-3 border text-right">Amount (RM)</th>
              <th class="px-4 py-3 border">Payment Date</th>
              <th class="px-4 py-3 border">Method</th>
              <th class="px-4 py-3 border">Status</th>
            </tr>
          </thead>
          <tbody class="bg-white">
            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr class="hover:bg-[var(--light-yellow)] transition">
                  <td class="px-4 py-3 border"><?= htmlspecialchars($row['payment_id']) ?></td>
                  <td class="px-4 py-3 border"><?= htmlspecialchars($row['cust_name']) ?></td>
                  <td class="px-4 py-3 border"><?= htmlspecialchars($row['cust_email']) ?></td>
                  <td class="px-4 py-3 border text-right"><?= number_format($row['amount'], 2) ?></td>
                  <td class="px-4 py-3 border"><?= date('d/m/Y H:i', strtotime($row['payment_date'])) ?></td>
                  <td class="px-4 py-3 border">
                    <span class="px-3 py-1 rounded-full text-xs font-medium <?= $row['payment_method'] === 'online_banking' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' ?>">
                      <?= ucwords(str_replace('_', ' ', $row['payment_method'])) ?>
                    </span>
                  </td>
                  <td class="px-4 py-3 border text-center">
                    <span class="<?= $row['staff_id'] ? 'text-green-700' : 'text-yellow-600' ?>">
                      <?= $row['staff_id'] ? 'Assigned' : 'Pending' ?>
                    </span>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center text-gray-500 py-4">No payments found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <p class="mt-4 text-sm text-gray-600">Total Payments: <?= $result->num_rows ?></p>
    </div>
  </main>
</div>

<!-- Footer -->
<footer class="bg-[var(--royal-yellow)] text-[var(--rich-brown)] text-center py-5 mt-auto shadow-inner">
  <p class="text-sm">&copy; <?= date('Y') ?> TenunLoka. All rights reserved.</p>
</footer>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
  const filter = this.value.toLowerCase();
  document.querySelectorAll('#paymentsTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
  });
});
</script>

</body>
</html>
