<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    die("Order not found.");
}

// Get order info
$stmt = $pdo->prepare("
    SELECT o.*, c.cust_name, c.cust_phoneNum, c.cust_Email 
    FROM orders o 
    JOIN customer c ON o.cust_id = c.cust_id
    WHERE o.order_id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

// Get ordered items
$stmt_items = $pdo->prepare("
    SELECT oi.quantity, oi.subtotal, p.product_name, p.image 
    FROM order_item oi
    JOIN product p ON oi.product_id = p.product_id
    WHERE oi.order_id = ?");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $status = $_POST['status'];
    $staff_id = $_SESSION['id'];
    $stmt_update = $pdo->prepare("UPDATE orders SET status=?, updated_by=?, updated_at=NOW() WHERE order_id=?");
    $stmt_update->execute([$status, $staff_id, $order_id]);
    header("Location: viewOrders.php");
    exit;
}

// Format date for display
$formatted_date = date('M j, Y \a\t g:i A', strtotime($order['order_date']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Orders | TenunLoka Staff</title>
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
    .status-completed { background-color: #d1fae5; color: #065f46; }
    .status-preparing { background-color: #fef3c7; color: #92400e; }
    .status-pending { background-color: #f3f4f6; color: #4b5563; }
    .status-ready { background-color: #dbeafe; color: #1e40af; }
    .accent-bg { background-color: var(--royal-yellow); }
    .accent-hover { background-color: var(--dark-yellow); }
    .primary-text { color: var(--rich-brown); }
    footer { flex-shrink: 0; margin-top: auto; }
    /* Enhanced table styles */
    .order-table { 
      border-collapse: separate; 
      border-spacing: 0; 
      border-radius: 0.5rem; 
      overflow: hidden; 
      box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
    }
    .order-table th { 
      background-color: #fef3c7; 
      color: #92400e; 
      font-weight: 600; 
      padding: 1rem 0.75rem; 
      text-align: left; 
      border-bottom: 2px solid #f3f4f6;
    }
    .order-table td { 
      padding: 1rem 0.75rem; 
      border-bottom: 1px solid #f3f4f6; 
      vertical-align: middle;
    }
    .order-table tr:hover { background-color: #fff5d2; }
    .order-table img { 
      width: 48px; 
      height: 48px; 
      object-fit: cover; 
      border-radius: 0.375rem; 
      border: 1px solid #e5e7eb;
    }
    /* Form styles */
    .status-select { 
      border: 2px solid #f59e0b; 
      border-radius: 0.5rem; 
      padding: 0.75rem; 
      font-size: 1rem; 
      background-color: white; 
      min-width: 200px;
    }
    .status-select:focus { 
      outline: none; 
      border-color: #d97706; 
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    .update-btn { 
      background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); 
      color: var(--rich-brown); 
      font-weight: 600; 
      padding: 0.75rem 1.5rem; 
      border-radius: 0.5rem; 
      transition: all 0.3s ease;
    }
    .update-btn:hover { 
      transform: translateY(-1px); 
      box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
    /* Sidebar enhancements */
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
    .sidebar-item svg { transition: color 0.2s ease; }
    .sidebar-item:hover svg { color: var(--dark-yellow); }
    /* Responsive adjustments */
    @media (max-width: 768px) { 
      .sidebar { display: none; } /* Hide sidebar on mobile for single page focus */
      .order-table { font-size: 0.875rem; }
      .order-table th, .order-table td { padding: 0.75rem 0.5rem; }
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
          <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka</span>
        </div>
        <!-- Optional: Add staff menu or name here for professionalism -->
        <div class="hidden md:flex items-center space-x-4 text-white">
          <span class="font-medium">Welcome</span>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Layout (Sidebar + Content) -->
  <div class="flex flex-1">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 shadow-lg hidden md:block">
      <nav class="p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 playfair">Dashboard</h2>
        <ul class="space-y-2 text-gray-700 text-sm font-medium">
          <li>
            <a href="../ManageLogin/editProfile.php" class="sidebar-item flex items-center p-3 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 6.196a9 9 0 01-13.758 11.608z" />
              </svg>
              Profile
            </a>
          </li>
          <li>
            <a href="../Product/staffProduct.php" class="sidebar-item flex items-center p-3 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13" />
              </svg>
              Manage Products
            </a>
          </li>
          <li>
            <a href="../ManageOrder/viewOrders.php" class="sidebar-item flex items-center p-3 rounded-lg active">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
              </svg>
              View Orders
            </a>
          </li>
          <li>
            <a href="../Payment/staff_payments.php" class="sidebar-item flex items-center p-3 rounded-lg">
              <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c1.38 0 2.5-1.12 2.5-2.5S13.38 3 12 3 9.5 4.12 9.5 5.5 10.62 8 12 8zM12 14v8m0 0H6m6 0h6" />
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
      <div class="max-w-4xl mx-auto">
        <div class="order-card">
          <div class="p-8">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-3xl font-bold playfair text-gray-800">
                Order #<?= htmlspecialchars($order_id) ?>
              </h2>
              <span class="status-badge status-<?= strtolower($order['status']) ?>">
                <?= ucfirst(htmlspecialchars($order['status'])) ?>
              </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
              <div>
                <h3 class="text-lg font-semibold playfair text-gray-700 mb-2">Customer Details</h3>
                <p class="text-gray-600"><strong>Name:</strong> <?= htmlspecialchars($order['cust_name']) ?></p>
                <p class="text-gray-600"><strong>Email:</strong> <?= htmlspecialchars($order['cust_Email']) ?></p>
                <p class="text-gray-600"><strong>Phone:</strong> <?= htmlspecialchars($order['cust_phoneNum']) ?></p>
              </div>
              <div>
                <h3 class="text-lg font-semibold playfair text-gray-700 mb-2">Order Details</h3>
                <p class="text-gray-600"><strong>Date:</strong> <?= $formatted_date ?></p>
                <p class="text-gray-600"><strong>Total:</strong> RM <?= number_format($order['total_price'], 2) ?></p>
              </div>
            </div>

<h3 class="text-xl font-semibold playfair text-gray-800 mb-4">Order Items</h3>
<div class="overflow-x-auto">
  <table class="order-table w-full mb-6">
    <thead>
      <tr>
        <th class="py-4 px-6" style="text-align: left;">Product</th>
        <th class="py-4 px-6" style="text-align: center;">Quantity</th>
        <th class="py-4 px-6" style="text-align: right;">Subtotal (RM)</th>
      </tr>>
    <tbody>
      <?php foreach ($items as $item): ?>
      <tr class="border-t border-gray-200 hover:bg-yellow-50 transition-colors duration-200">
        <td class="py-4 px-6 font-medium text-gray-800">
          <?= htmlspecialchars($item['product_name']) ?>
        </td>
        <td class="py-4 px-6 text-center font-semibold text-gray-700">
          <?= $item['quantity'] ?>
        </td>
        <td class="py-4 px-6 text-right font-semibold text-gray-800">
          RM <?= number_format($item['subtotal'], 2) ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

            <form method="POST" class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-6">
              <div class="flex-1">
                <label class="block mb-2 text-gray-700 font-semibold playfair">Update Order Status</label>
                <select name="status" class="status-select w-full sm:w-auto">
                  <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                  <option value="preparing" <?= $order['status'] === 'preparing' ? 'selected' : '' ?>>Preparing</option>
                  <option value="ready" <?= $order['status'] === 'ready' ? 'selected' : '' ?>>Ready for Pickup</option>
                  <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
              </div>
              <button type="submit" class="update-btn flex items-center gap-2">
                <i class="fas fa-sync-alt"></i>
                Update Status
              </button>
            </form>

            <a href="viewOrders.php" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 font-medium transition-colors">
              <i class="fas fa-arrow-left"></i>
              Back to Orders
            </a>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Footer -->
  <footer class="royal-gradient text-rich-brown py-6 select-none">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved. 
    </div>
  </footer>
</body>
</html>