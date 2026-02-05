<?php
require_once '../config.php';
session_start();


if (!isset($_SESSION['cust_id'])) {
    header('Location: ../ManageLogin/login.php');
    exit;
}


if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('Invalid request. Please try again.');
}


$total = floatval($_POST['total'] ?? 0);
$address = trim($_POST['address'] ?? '');
$remarks = trim($_POST['remarks'] ?? '');
$payment_method = trim($_POST['payment_method'] ?? '');

if (empty($address) || empty($payment_method) || $total <= 0) {
    die('Missing required fields. Please go back and try again.');
}


if (empty($_SESSION['cart'])) {
    die('No items in cart. Please add items and try again.');
}


$actual_total = calculateCartTotal($pdo, $_SESSION['cart']);

if (abs($total - $actual_total) > 0.01) {
    die('Cart total mismatch. Please refresh your cart.');
}

try {
    $pdo->beginTransaction();

  
    $stmt = $pdo->prepare("INSERT INTO orders (cust_id, order_date, total_price, status, address, remarks) 
                           VALUES (?, NOW(), ?, 'pending', ?, ?)");
    $stmt->execute([$_SESSION['cust_id'], $actual_total, $address, $remarks]);
    $order_id = $pdo->lastInsertId();

    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt_prod = $pdo->prepare("SELECT price, quantity FROM product WHERE product_id = ? AND status = 'approved'");
        $stmt_prod->execute([$product_id]);
        $product = $stmt_prod->fetch(PDO::FETCH_ASSOC);

        if ($product && $quantity <= $product['quantity']) {
            $subtotal = $product['price'] * $quantity;

            $stmt_item = $pdo->prepare("INSERT INTO order_item (quantity, subtotal, order_id, product_id, cust_id)
                                        VALUES (?, ?, ?, ?, ?)");
            $stmt_item->execute([$quantity, $subtotal, $order_id, $product_id, $_SESSION['cust_id']]);

            $pdo->prepare("UPDATE product SET quantity = quantity - ? WHERE product_id = ?")
                ->execute([$quantity, $product_id]);
        } else {
            throw new Exception("Invalid quantity for product ID $product_id");
        }
    }

    // Step 3: Payment record
    $stmt_pay = $pdo->prepare("INSERT INTO payment (amount, payment_date, payment_method, staff_id, cust_id)
                               VALUES (?, NOW(), ?, NULL, ?)");
    $stmt_pay->execute([$actual_total, $payment_method, $_SESSION['cust_id']]);

    // Commit
    $pdo->commit();

   
    unset($_SESSION['cart']);
    $_SESSION['cart_count'] = 0;
    $_SESSION['order_success'] = $order_id;

    header('Location: order_success.php');
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die('Order processing failed: ' . $e->getMessage());
}
?>
