<?php
session_start();
require_once '../config.php';

// Restrict to staff only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

$staff_id = $_SESSION['staff_id'] ?? null;
$staff_name = $_SESSION['staff_name'] ?? 'Staff';

// Connect to DB if not already connected
if (!isset($conn)) {
    $conn = new mysqli("localhost", "root", "", "tenunloka");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
}

// Fetch order list
$sql = "SELECT o.order_id, o.total_price, o.order_date, o.status, c.cust_name, c.cust_email
        FROM orders o
        JOIN customer c ON o.cust_id = c.cust_id
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>View Orders | TenunLoka</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@400;500;600&display=swap');

  :root {
    --royal-yellow: #F5D042;
    --dark-yellow: #D4A418;
    --light-yellow: #FFF5D2;
    --rich-brown: #3A2D1C;
  }

  body { font-family: 'Poppins', sans-serif; background-color: #FFF9EA; color: var(--rich-brown); }
  .playfair { font-family: 'Playfair Display', serif; }
  .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
  .sidebar-item:hover { background-color: var(--light-yellow); transition: 0.3s; }
  .sidebar-item.active { background-color: var(--light-yellow); font-weight: 600; }

  /* Match staff_payments.php table look */
  table { width: 100%; border-collapse: collapse; background-color: white; border-radius: 8px; overflow: hidden; }
  thead { background-color: var(--royal-yellow); color: var(--rich-brown); }
  th, td { padding: 12px 15px; text-align: left; }
  tbody tr:nth-child(even) { background-color: #FFFDF5; }
  tbody tr:hover { background-color: var(--light-yellow); transition: 0.2s; }
  th { font-weight: 600; font-size: 0.95rem; text-transform: uppercase; }
  td { font-size: 0.9rem; }

  .badge {
    display: inline-block;
    padding: 0.35em 0.75em;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 9999px;
    text-transform: capitalize;
  }
  .bg-pending { background-color: #fde68a; color: #92400e; }
  .bg-processing { background-color: #e0f2fe; color: #1e3a8a; }
  .bg-completed { background-color: #d1fae5; color: #065f46; }
  .bg-cancelled { background-color: #fee2e2; color: #991b1b; }

  .footer { background-color: var(--royal-yellow); color: var(--rich-brown); text-align: center; padding: 15px; margin-top: 30px; }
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
    <span class="text-white font-medium">Hello, <?= htmlspecialchars($staff_name) ?> 👋</span>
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
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M5.121 17.804A9 9 0 1118.88 6.196a9 9 0 01-13.758 11.608z" />
              </svg>
              Profile
            </a>
          </li>
          <li>
            <a href="../Product/staffProduct.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13" />
              </svg>
              Manage Products
            </a>
          </li>
          <li>
            <a href="../ManageOrder/viewOrders.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
              </svg>
              View Orders
            </a>
          </li>
          <li>
            <a href="../Payment/staff_payments.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 8c1.38 0 2.5-1.12 2.5-2.5S13.38 3 12 3 9.5 4.12 9.5 5.5 10.62 8 12 8zM12 14v8m0 0H6m6 0h6" />
              </svg>
              Payment List
            </a>
          </li>
          <li>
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
  <main class="flex-1 p-8">
    <h1 class="text-2xl font-semibold mb-4 playfair">Customer Orders</h1>
  

    <div class="bg-white p-4 rounded-lg shadow-md">
      <input type="text" id="searchInput" placeholder="Search by name, email, or status..." class="w-full mb-4 p-2 border border-gray-300 rounded-md">
      <div class="overflow-x-auto">
        <table>
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer Name</th>
              <th>Email</th>
              <th>Total (RM)</th>
              <th>Order Date</th>
              <th>Status</th>
              <th>Action</th>

            </tr>
          </thead>
      <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
      <?php
        $statusClass = match(strtolower($row['status'])) {
          'pending' => 'bg-pending',
          'processing' => 'bg-processing',
          'completed' => 'bg-completed',
          'cancelled' => 'bg-cancelled',
          default => 'bg-pending'
        };
      ?>
      <tr>
        <td>#<?= str_pad($row['order_id'], 5, '0', STR_PAD_LEFT) ?></td>
        <td><?= htmlspecialchars($row['cust_name']) ?></td>
        <td><?= htmlspecialchars($row['cust_email']) ?></td>
        <td>RM <?= number_format($row['total_price'], 2) ?></td>
        <td><?= date('d/m/Y H:i', strtotime($row['order_date'])) ?></td>
        <td><span class="badge <?= $statusClass ?>"><?= ucfirst($row['status']) ?></span></td>

        <!-- ✅ Insert this button column -->
        <td>
          <a href="viewOrderDetails.php?order_id=<?= $row['order_id'] ?>" 
             class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
            View
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
</tbody>

        </table>
      </div>
      <p class="text-sm text-gray-600 mt-3">Total Orders: <?= $result->num_rows ?></p>
    </div>
  </main>
</div>

<!-- Footer -->
<footer class="footer">
  <p>&copy; <?= date('Y') ?> TenunLoka. All rights reserved.</p>
</footer>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
  const filter = this.value.toLowerCase();
  const rows = document.querySelectorAll('tbody tr');
  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(filter) ? '' : 'none';
  });
});
</script>

</body>
</html>
