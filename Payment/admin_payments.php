<?php
require_once '../config.php';
checkAuth('admin'); // Ensure admin is logged in

$stmt = $pdo->prepare("
    SELECT p.payment_id, p.amount, p.payment_date, p.payment_method, 
           c.cust_name, c.cust_email, 
           s.staff_name AS handled_by
    FROM payment p 
    JOIN customer c ON p.cust_id = c.cust_id 
    LEFT JOIN staff s ON p.staff_id = s.staff_id 
    ORDER BY p.payment_date DESC
");
$stmt->execute();
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>All Payments | TenunLoka</title>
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
      min-height:100vh;
      display:flex;
      flex-direction:column;
    }
    .playfair { font-family:'Playfair Display',serif; }
    .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
    main { flex: 1; } /* ensures footer stays at bottom */
  </style>
</head>
<body class="flex flex-col min-h-screen">
<!-- Header -->
<header class="royal-gradient shadow-lg">
  <div class="container mx-auto px-4 py-4 flex items-center justify-between">
    
    <!-- Left: Logo + Name -->
    <div class="flex items-center space-x-2">
      <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-14" />
      <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka</span>
    </div>

    <!-- Center: Navigation Menu -->
    <div class="flex-1 flex justify-center">
      <nav class="flex space-x-8">
        <a href="../Home/collection.php" class="text-white font-medium px-2 py-2 hover:underline hover:text-yellow-200 transition">Collections</a>
        <a href="../Home/visitors.php" class="text-white font-medium px-2 py-2 hover:underline hover:text-yellow-200 transition">Gallery</a>
        <a href="../Home/about.php" class="text-white font-medium px-2 py-2 hover:underline hover:text-yellow-200 transition">About</a>
      </nav>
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
    <main class="flex-grow container mx-auto px-4 py-10 max-w-7xl">
      <h2 class="text-3xl font-semibold playfair mb-6">Customer Payments</h2>

      <div class="overflow-x-auto bg-white rounded-2xl shadow-md border border-yellow-200">
        <table id="paymentsTable" class="min-w-full border-collapse">
          <thead class="bg-[var(--royal-yellow)] text-[var(--rich-brown)] text-left">
            <tr>
              <th class="px-6 py-3 font-semibold text-sm uppercase">Payment ID</th>
              <th class="px-6 py-3 font-semibold text-sm uppercase">Customer</th>
              <th class="px-6 py-3 font-semibold text-sm uppercase">Email</th>
              <th class="px-6 py-3 font-semibold text-sm uppercase">Amount (RM)</th>
              <th class="px-6 py-3 font-semibold text-sm uppercase">Date</th>
              <th class="px-6 py-3 font-semibold text-sm uppercase">Method</th>
          
            </tr>
          </thead>
          <tbody>
            <?php foreach ($payments as $payment): ?>
            <tr class="border-t border-yellow-100 hover:bg-[var(--light-yellow)] transition">
              <td class="px-6 py-3"><?php echo htmlspecialchars($payment['payment_id']); ?></td>
              <td class="px-6 py-3 font-medium"><?php echo htmlspecialchars($payment['cust_name']); ?></td>
              <td class="px-6 py-3"><?php echo htmlspecialchars($payment['cust_email']); ?></td>
              <td class="px-6 py-3 font-semibold">RM <?php echo number_format($payment['amount'], 2); ?></td>
              <td class="px-6 py-3"><?php echo date('d/m/Y H:i', strtotime($payment['payment_date'])); ?></td>
              <td class="px-6 py-3">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium 
                  <?php echo ($payment['payment_method'] === 'online_banking') 
                    ? 'bg-yellow-300 text-[var(--rich-brown)]' 
                    : 'bg-yellow-200 text-[var(--rich-brown)]'; ?>">
                  <?php echo ucwords(str_replace('_', ' ', $payment['payment_method'])); ?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <p class="text-sm text-gray-600 mt-4">
        Total Payments: <?php echo count($payments); ?> | For data export, use phpMyAdmin tools.
      </p>
    </main>
  </div>

  <!-- Footer -->
  <footer class="bg-[var(--royal-yellow)] text-[var(--rich-brown)] text-center py-5 shadow-inner">
    <p class="text-sm">&copy; <?= date('Y') ?> TenunLoka. All rights reserved.</p>
  </footer>

</body>
</html>
