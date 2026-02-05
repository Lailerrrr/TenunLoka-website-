<?php
// ✅ Start session only if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Database configuration
$host = '127.0.0.1';
$dbname = 'tenunloka';
$username = 'root'; // Default for XAMPP/WAMP
$password = '';     // Default for XAMPP/WAMP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

/**
 * ✅ Calculate total cart amount (with optional delivery fee)
 * - Reads prices directly from DB for each product
 * - Returns numeric total
 * 
 * @param PDO $pdo Database connection
 * @param bool $includeDelivery Whether to include RM10 delivery fee
 * @return float Total price
 */
function calculateCartTotal($pdo, $includeDelivery = false)
{
    if (empty($_SESSION['cart'])) {
        return 0;
    }

    $total = 0;
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt = $pdo->prepare("SELECT price FROM product WHERE product_id = ? AND status = 'approved'");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            $total += $product['price'] * $quantity;
        }
    }

    // ✅ Add RM10 delivery fee if requested
    if ($includeDelivery) {
        $total += 10.00;
    }

    return $total;
}

/**
 * ✅ Authentication Check Function
 * - Ensures user is logged in with the specified role
 * - Redirects to login if not authenticated
 * - Assumes your login sets $_SESSION['role'] (e.g., 'admin' or 'staff'),
 *   $_SESSION['user_id'], and optionally $_SESSION['user_name']
 * 
 * @param string|null $role Required role ('admin', 'staff', etc.). If null, checks login only.
 * @return void
 */
function checkAuth($role = null)
{
    if (!isset($_SESSION['role'])) {
        header('Location: login.php'); // Redirect to your login page (adjust path if needed)
        exit();
    }
    
    if ($role !== null && $_SESSION['role'] !== $role) {
        // Optional: Log unauthorized access or show error page
        die("Access denied. You do not have permission for this role.");
        // Or redirect: header('Location: unauthorized.php'); exit();
    }
}
?>