<?php
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

$filter = $_GET['filter'] ?? '';
$search = $_GET['search'] ?? '';

$sql = "SELECT o.order_id, o.cust_id, o.total_price, o.order_date, o.status, c.cust_name 
        FROM orders o 
        JOIN customer c ON o.cust_id = c.cust_id 
        WHERE 1";

if (!empty($filter)) {
    $sql .= " AND o.status = '" . $conn->real_escape_string($filter) . "'";
}

if (!empty($search)) {
    $sql .= " AND (c.cust_name LIKE '%" . $conn->real_escape_string($search) . "%' 
             OR o.order_id LIKE '%" . $conn->real_escape_string($search) . "%')";
}

$sql .= " ORDER BY o.order_date DESC";
$result = $conn->query($sql);
if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Manage Orders | TenunLoka</title>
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
    .order-card { 
      background: white; 
      border-radius: 0.75rem; 
      box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1); 
      border-left: 4px solid var(--royal-yellow); 
      transition: all 0.3s ease; 
    }
    .order-card:hover { 
      box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1); 
      transform: translateY(-1px);
    }
    .status-badge { 
      padding: 0.5rem 1rem; 
      border-radius: 9999px; 
      font-size: 0.875rem; 
      font-weight: 600; 
      text-transform: uppercase; 
      letter-spacing: 0.05em;
    }
    .status-pending { background-color: #f3f4f6; color: #4b5563; }
    .status-preparing { background-color: #fef3c7; color: #92400e; }
    .status-shipped { background-color: #dbeafe; color: #1e40af; }
    .status-completed { background-color: #d1fae5; color: #065f46; }
    .status-cancelled { background-color: #fee2e2; color: #991b1b; }
    .accent-bg { background-color: var(--royal-yellow); }
    .accent-hover { background-color: var(--dark-yellow); }
    .primary-text { color: var(--rich-brown); }
    footer { flex-shrink: 0; margin-top: auto; }
    /* Enhanced table styles for admin view */
    .admin-table { 
      border-collapse: separate; 
      border-spacing: 0; 
      border-radius: 0.5rem; 
      overflow: hidden; 
      box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
    }
    .admin-table th { 
      background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); 
      color: var(--rich-brown); 
      font-weight: 600; 
      padding: 1rem 0.75rem; 
      text-align: left; 
      border-bottom: 2px solid #f3f4f6;
    }
    .admin-table td { 
      padding: 1rem 0.75rem; 
      border-bottom: 1px solid #f3f4f6; 
      vertical-align: middle;
    }
    .admin-table tr:hover { background-color: var(--light-yellow); }
    /* Filter form styles */
    .filter-select { 
      border: 2px solid var(--royal-yellow); 
      border-radius: 0.5rem; 
      padding: 0.75rem; 
      font-size: 1rem; 
      background-color: white; 
      min-width: 200px;
    }
    .filter-select:focus { 
      outline: none; 
      border-color: var(--dark-yellow); 
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    .filter-input { 
      border: 2px solid #f3f4f6; 
      border-radius: 0.5rem; 
      padding: 0.75rem; 
      font-size: 1rem; 
      flex: 1;
    }
    .filter-input:focus { 
      outline: none; 
      border-color: var(--royal-yellow); 
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    .filter-btn { 
      background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); 
      color: var(--rich-brown); 
      font-weight: 600; 
      padding: 0.75rem 1.5rem; 
      border-radius: 0.5rem; 
      transition: all 0.3s ease;
      border: none;
    }
    .filter-btn:hover { 
      transform: translateY(-1px); 
      box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
    /* Sidebar styles */
    .sidebar-item { 
      color: #6b7280; 
      transition: all 0.2s ease; 
      border-radius: 0.5rem;
    }
    .sidebar-item:hover, .sidebar-item.active { 
      background-color: var(--light-yellow); 
      color: var(--rich-brown); 
      transform: translateX(2px);
    }
    .sidebar-item i { transition: color 0.2s ease; }
    .sidebar-item:hover i { color: var(--dark-yellow); }
    /* Responsive */
    @media (max-width: 768px) { 
      aside { display: none; } 
      .admin-table { font-size: 0.875rem; }
      .admin-table th, .admin-table td { padding: 0.75rem 0.5rem; }
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">
  <!-- Header -->
  <header class="royal-gradient shadow-lg">
    <div class="container mx-auto px-6 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-2">
          <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-14">
          <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka Admin</span>
        </div>
    </div>
  </header>

  <!-- Main Layout (Sidebar + Content) -->
  <div class="flex flex-1">
   <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 shadow-lg">
      <nav class="p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h2>
        <ul class="space-y-3 text-gray-700 text-sm font-medium">
         <li>
  <a href="../Home/adminPage.php" class="sidebar-item flex items-center p-2 rounded-lg">
    <!-- Dashboard Icon (Grid style) -->
    <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
      viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round"
        d="M3 3h7v7H3V3zm0 11h7v7H3v-7zm11-11h7v7h-7V3zm0 11h7v7h-7v-7z" />
    </svg>
    Dashboard
  </a>
</li>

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
            <a href="../Product/adminProduct.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13" />
              </svg>
              Manage Products
            </a>
          </li>
          <li>
            <a href="../ManageOrder/admin_manage_orders.php" class="sidebar-item flex items-center p-2 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
              </svg>
              View Orders
            </a>
          </li>
          <li>
            <a href="../Payment/admin_payments.php" class="sidebar-item flex items-center p-2 rounded-lg">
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
    <main class="flex-1 bg-gray-50 p-6">
      <div class="max-w-6xl mx-auto">
        <div class="order-card">
          <div class="p-8">
            <h1 class="text-3xl font-bold playfair text-gray-800 mb-2">Customer Orders Overview</h1>
            <p class="text-gray-600 mb-6">Admin can view all orders handled by staff. Status updates are restricted to staff only.</p>

            <!-- Filter & Search -->
            <form method="GET" class="flex flex-col md:flex-row gap-4 mb-6 p-4 bg-white rounded-lg shadow-sm">
              <select name="filter" class="filter-select">
                <option value="">All Status</option>
                <option value="Pending" <?= $filter=='Pending'?'selected':'' ?>>Pending</option>
                <option value="Preparing" <?= $filter=='Preparing'?'selected':'' ?>>Preparing</option>
                <option value="Ready" <?= $filter=='Shipped'?'selected':'' ?>>Ready</option>
                <option value="Completed" <?= $filter=='Completed'?'selected':'' ?>>Completed</option>
                <option value="Cancelled" <?= $filter=='Cancelled'?'selected':'' ?>>Cancelled</option>
              </select>
              <input type="text" name="search" placeholder="Search by Customer or Order ID" class="filter-input" value="<?= htmlspecialchars($search) ?>">
              <button type="submit" class="filter-btn flex items-center gap-2">
                <i class="fas fa-search"></i>
                Filter
              </button>
            </form>

            <!-- Orders Table -->
            <div class="overflow-x-auto">
              <table class="admin-table w-full">
                <thead>
                  <tr>
                    <th style="text-align: center;">Order ID</th>
                    <th style="text-align: left;">Customer</th>
                    <th style="text-align: right;">Total (RM)</th>
                    <th style="text-align: center;">Date</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): 
                      $formatted_date = date('M j, Y \a\t g:i A', strtotime($row['order_date']));
                      $status_class = 'status-' . strtolower($row['status']);
                    ?>
                      <tr class="border-t border-gray-200 hover:bg-yellow-50 transition-colors duration-200">
                        <td style="text-align: center; font-semibold;"><?= htmlspecialchars($row['order_id']) ?></td>
                        <td style="text-align: left;"><?= htmlspecialchars($row['cust_name']) ?></td>
                        <td style="text-align: right; font-semibold;">RM <?= number_format($row['total_price'], 2) ?></td>
                        <td style="text-align: center;"><?= $formatted_date ?></td>
                        <td style="text-align: center;">
                          <span class="status-badge <?= $status_class ?>">
                            <?= htmlspecialchars($row['status']) ?>
                          </span>
                        </td>
                        <td style="text-align: center;">
                          <a href="admin_view_order_details.php?id=<?= $row['order_id'] ?>" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-medium transition-colors">
                            <i class="fas fa-eye"></i>
                            View Details
                          </a>
                        </td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="6" class="text-center py-8 text-gray-500">No orders found.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

     <!-- Footer -->
  <footer class="royal-gradient text-black py-6 select-none">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved. 
    </div>
  </footer>
</body>
</html>