<?php
session_start();

// Check if customer is logged in (required for adding to cart)
if (!isset($_SESSION['cust_id'])) {
    header("Location: ../ManageLogin/login.php?redirect=product.php&id=" . ($_GET['id'] ?? 0));
    exit;
}

// Allow everyone to view product details, but cart requires login (handled above)

// Database connection
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get product ID from URL
$product_id = $_GET['id'] ?? 0;
$product_id = (int)$product_id;

$sql = "SELECT p.*, s.staff_name 
        FROM product p
        LEFT JOIN staff s ON s.staff_id = p.staff_id
        WHERE p.product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found!");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($product['product_name']) ?> - TenunLoka</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap');

    :root {
      --royal-yellow: #F5D042;
      --dark-yellow: #D4A418;
      --light-yellow: #FFF5D2;
      --rich-brown: #3A2D1C;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--light-yellow);
      color: var(--rich-brown);
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .header {
      background: var(--royal-yellow);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 10;
      height: 72px;
      display: flex;
      align-items: center;
      padding: 0 1.5rem;
    }

    .header .logo-text {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      font-size: 1.75rem;
      color: white;
      user-select: none;
      margin-left: 0.5rem;
    }

    main {
      flex-grow: 1;
      padding: 1rem;
      padding-top: 100px; /* space for fixed header */
      padding-bottom: 80px; /* space for fixed footer */
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }

    .product-container {
      max-width: 1200px;
      width: 100%;
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgb(0 0 0 / 0.1);
      overflow: hidden;
    }

    .image-container {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem; /* Adds balanced padding around the image for better fit */
      background-color: #f8f9fa;
      min-height: 300px; /* Ensures consistent container height for balance */
    }

    .product-image {
      width: 100%;
      max-width: 350px; /* Limits max width to prevent stretching on wide screens */
      max-height: 280px; /* Suitable height: prominent but not overwhelming */
      height: auto; /* Allows natural aspect ratio */
      object-fit: contain; /* Shows whole image without cropping/distortion */
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Subtle shadow for professional depth */
    }

    .product-details {
      padding: 2.5rem;
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .product-title {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      font-size: 2.5rem;
      color: var(--rich-brown);
      margin: 0;
    }

    .product-category {
      font-size: 0.95rem;
      color: var(--dark-yellow);
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .product-description {
  font-size: 1.1rem;
  line-height: 1.6;
  color: var(--rich-brown);
  margin-bottom: 1rem;
  white-space: normal;   /* makes sure text wraps */
  overflow-wrap: break-word; /* breaks very long words */
}


    .product-price {
      font-size: 2rem;
      font-weight: 700;
      color: var(--royal-yellow);
      margin: 1rem 0;
    }

    .product-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      font-size: 0.9rem;
      color: #6b7280;
      margin-bottom: 1.5rem;
    }

    .quantity-section {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin: 1.5rem 0;
    }

    .quantity-section label {
      font-weight: 600;
      font-size: 1rem;
      color: var(--rich-brown);
      white-space: nowrap;
    }

    .quantity-selector {
      display: flex;
      align-items: center;
      border: 1.5px solid #d1d5db;
      border-radius: 8px;
      overflow: hidden;
      background: white;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .quantity-btn {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f9fafb;
      color: var(--rich-brown);
      font-size: 1.25rem;
      font-weight: 600;
      border: none;
      cursor: pointer;
      transition: all 0.2s ease;
      user-select: none;
    }

    .quantity-btn:hover:not(:disabled) {
      background: var(--light-yellow);
      color: var(--dark-yellow);
    }

    .quantity-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .quantity-input {
      width: 60px;
      height: 40px;
      text-align: center;
      border: none;
      background: transparent;
      font-size: 1.1rem;
      font-weight: 500;
      color: var(--rich-brown);
      outline: none;
    }

    .stock-info {
      font-size: 0.9rem;
      color: #059669;
      font-weight: 500;
    }

    .action-buttons {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      margin-top: 1.5rem;
    }

    /* Footer Styles */
    footer {
      background-color: var(--royal-yellow);
      color: var(--rich-brown);
      padding: 1rem 0;
      text-align: center;
      font-size: 0.875rem;
      font-weight: 500;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      z-index: 5;
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
      user-select: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .product-details {
        padding: 1.5rem;
      }
      .product-title {
        font-size: 2rem;
      }
      .quantity-section {
        flex-direction: column;
        align-items: stretch;
      }
      .quantity-selector {
        justify-content: center;
      }
      .action-buttons {
        flex-direction: column;
      }
      .image-container {
        padding: 1rem;
        min-height: 250px;
      }
      .product-image {
        max-width: 100%;
        max-height: 220px;
      }
    }

    @media (max-width: 480px) {
      .image-container {
        min-height: 200px;
      }
      .product-image {
        max-height: 180px;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="container mx-auto flex items-center">
      <img src="/TenunLoka/logo baru.png" alt="TenunLoka Logo" class="h-14" />
      <span class="logo-text ml-3">TenunLoka</span>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <div class="product-container">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
        <!-- Product Image Container -->
        <div class="image-container">
          <img src="../Product/uploads/<?= htmlspecialchars($product['image'] ?? 'default.jpg') ?>"
               alt="<?= htmlspecialchars($product['product_name'] ?? 'Product Image') ?>"
               class="product-image" />
        </div>

        <!-- Product Details -->
        <div class="product-details">
          <div class="product-category">Category: <?= htmlspecialchars($product['category'] ?? 'Uncategorized') ?></div>
          
          <h1 class="product-title"><?= htmlspecialchars($product['product_name'] ?? '') ?></h1>
          
          <div class="product-meta">
            <span>Stock: <?= (int)($product['quantity'] ?? 0) ?> available</span>
          </div>
          
          <div class="product-price">RM <?= number_format($product['price'] ?? 0, 2) ?></div>
          
         <div class="product-description">
    <?= nl2br($product['description'] ?? 'No description available.') ?>
</div>

      </div>
    </div>
  </main>

  <!-- Fixed Footer -->
  <footer>
    <div class="container mx-auto max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
    </div>
  </footer>

  <script>
    function updateQuantity(change) {
      const input = document.getElementById('quantity');
      if (!input) return; // Exit if quantity input not present
      
      const decreaseBtn = document.getElementById('decreaseBtn');
      const maxQty = parseInt(input.max);
      let value = parseInt(input.value) + change;
      
      value = Math.max(1, Math.min(maxQty, value));
      input.value = value;
      
      // Disable decrease if at minimum
      if (decreaseBtn) {
        decreaseBtn.disabled = value <= 1;
      }
      
      // Update any hidden form input if present
      const formInput = document.querySelector('input[name="quantity"]');
      if (formInput && formInput !== input) {
        formInput.value = value;
      }
    }
    
    // Initialize: Disable decrease if starting at 1
    document.addEventListener('DOMContentLoaded', function() {
      const decreaseBtn = document.getElementById('decreaseBtn');
      if (decreaseBtn) {
        decreaseBtn.disabled = true;
      }
    });
  </script>
</body>
</html>