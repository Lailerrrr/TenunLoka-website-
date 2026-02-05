<?php
session_start();

// Allow only staff
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../ManageLogin/login.php");
    exit;
}

// Session variables
$staff_id = $_SESSION['staff_id'] ?? 0;
$staffName = $_SESSION['name'] ?? "Staff";

// DB connection
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Create uploads folder if not exist
$uploadsDir = __DIR__ . '/uploads';
if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

// =================================================================
// PHASE 1: FIREBASE CONFIGURATION AND SYNC FUNCTION
// =================================================================

define('FIREBASE_PROJECT_ID', 'pusattenunan-b90c4');
define('FIREBASE_URL_BASE', 'https://' . FIREBASE_PROJECT_ID . '.firebaseio.com/products'); 

/**
 * Generates a unique Firebase-style ID
 */
function generateFirebaseId() {
    return implode('', array_map(function() {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-_';
        return $chars[rand(0, strlen($chars) - 1)];
    }, range(1, 20)));
}

/**
 * Sends the product data to the Firebase Realtime Database using the REST API.
 * ⭐ FIXED: Using proper Firebase ID instead of MySQL ID
 */
function sync_to_firebase($firebase_id, $product_data) {
    $json_data = json_encode($product_data);
    $url = FIREBASE_URL_BASE . '/' . $firebase_id . '.json';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT"); 
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data); 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($json_data)
    ));
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($http_code >= 200 && $http_code < 300) {
        return ['success' => true, 'message' => "Firebase sync successful."];
    } else {
        return ['success' => false, 'message' => "Firebase sync failed. HTTP Code: $http_code. Error: $curl_error. Response: $response"];
    }
}


// --- Handle Create & Update ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id   = $_POST['product_id'] ?? '';
    $product_name = trim($_POST['product_name'] ?? '');
    $category     = trim($_POST['category'] ?? '');
    $price        = $_POST['price'] ?? '';
    $quantity     = $_POST['quantity'] ?? '';
    $description  = trim($_POST['description'] ?? '');

    // Validate form input
    if ($product_name === '' || $category === '' || $price === '' || $quantity === '' || $description === '') {
        echo "<script>alert('Please fill in all fields.');</script>";
    } else {
        // Handle image upload
        $newImageName = '';
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newImageName = 'prod_' . time() . '_' . mt_rand(1000,9999) . '.' . strtolower($ext);
            $targetPath = $uploadsDir . '/' . $newImageName;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                echo "<script>alert('Image upload failed.');</script>";
                $newImageName = '';
            }
        }

        // --- Add new product (Web entry) ---
        if ($product_id === '') {
            if ($newImageName === '') {
                echo "<script>alert('Please upload an image for new products.');</script>";
            } else {
                // ⭐ CRITICAL FIX #1: Generate Firebase ID BEFORE inserting
                $firebase_id = generateFirebaseId();
                
                // Includes sync_status, source='mysql', firebase_id
                $stmt = $conn->prepare("
                    INSERT INTO product (product_name, category, price, quantity, description, staff_id, image, status, sync_status, source, firebase_id) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', 'mysql', ?)
                ");
                // Types: s=string, s=string, d=double, i=integer, s=string, i=integer, s=string, s=string
                $stmt->bind_param("ssdissss", $product_name, $category, $price, $quantity, $description, $staff_id, $newImageName, $firebase_id);

                if ($stmt->execute()) {
                    // ⭐ START NEW PRODUCT SYNC LOGIC (MySQL -> Firebase)
                    $new_mysql_id = $conn->insert_id; 
                    $stmt->close(); 

                    // IMPORTANT: Replace this IP with your actual public/local IP for the server
                    $image_public_url = "http://192.168.1.18/tenunloka/Product/uploads/" . $newImageName; 
                    
                    // ⭐ CRITICAL FIX #2: Use firebase_id for Firebase, not MySQL ID
                    $firebase_data = [
                        "product_id" => $new_mysql_id,
                        "product_name" => $product_name,        
                        "category" => $category,          
                        "price" => (float)$price,
                        "quantity" => (int)$quantity,
                        "description" => $description,
                        "image" => $image_public_url, 
                        "staff_id" => $staff_id,
                        "status" => "pending",
                        "created_at" => date('Y-m-d H:i:s'),
                        "updated_at" => date('Y-m-d H:i:s')
                    ];

                    $sync_result = sync_to_firebase($firebase_id, $firebase_data);

                    // ⭐ CRITICAL FIX #3: Update the MySQL record with the firebase_id and sync status
                    $sync_status_db = $sync_result['success'] ? 'synced' : 'error';
                    $update_sql = "UPDATE product SET firebase_id = ?, sync_status = ?, synced_at = NOW() WHERE product_id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("ssi", $firebase_id, $sync_status_db, $new_mysql_id);
                    $update_stmt->execute();
                    $update_stmt->close();
                    
                    if ($sync_result['success']) {
                        echo "<script>alert('✅ Product added and synced to Firebase!\\nMySQL ID: $new_mysql_id\\nFirebase ID: $firebase_id'); window.location.href='staffProduct.php';</script>";
                    } else {
                        error_log("Firebase Sync Failure (Insert): " . $sync_result['message']);
                        echo "<script>alert('⚠️ Product added to MySQL but Firebase sync FAILED!\\n\\nError: " . htmlspecialchars($sync_result['message']) . "'); window.location.href='staffProduct.php';</script>";
                    }
                    // ⭐ END NEW PRODUCT SYNC LOGIC

                } else {
                    echo "<script>alert('Failed to add product: " . $conn->error . "');</script>";
                    $stmt->close();
                }
            }

        // --- Update existing product (Web entry) ---
        } else {
            // Fetch existing product data before updating
            $existing_image = '';
            $existing_firebase_id = '';
            $fetch_stmt = $conn->prepare("SELECT image, firebase_id FROM product WHERE product_id = ?");
            $fetch_stmt->bind_param("i", $product_id);
            $fetch_stmt->execute();
            $fetch_stmt->bind_result($existing_image, $existing_firebase_id);
            $fetch_stmt->fetch();
            $fetch_stmt->close();

            // ⭐ CRITICAL FIX #4: Use existing firebase_id or generate new one
            $firebase_id = !empty($existing_firebase_id) && $existing_firebase_id !== '0' ? $existing_firebase_id : generateFirebaseId();
            $current_image_name = ($newImageName !== '') ? $newImageName : $existing_image;

            if ($newImageName !== '') {
                $stmt = $conn->prepare("
                    UPDATE product 
                    SET product_name=?, category=?, price=?, quantity=?, description=?, image=?, firebase_id=?, sync_status='pending', synced_at=NULL 
                    WHERE product_id=? AND staff_id=?
                ");
                // Types: s=string, s=string, d=double, i=integer, s=string, s=string, s=string, i=integer, i=integer
                $stmt->bind_param("ssdiisii", $product_name, $category, $price, $quantity, $description, $newImageName, $firebase_id, $product_id, $staff_id);
            } else {
                $stmt = $conn->prepare("
                    UPDATE product 
                    SET product_name=?, category=?, price=?, quantity=?, description=?, firebase_id=?, sync_status='pending', synced_at=NULL
                    WHERE product_id=? AND staff_id=?
                ");
                // Types: s=string, s=string, d=double, i=integer, s=string, s=string, i=integer, i=integer
                $stmt->bind_param("ssdisii", $product_name, $category, $price, $quantity, $description, $firebase_id, $product_id, $staff_id);
            }

            if ($stmt->execute()) {
                $stmt->close();

                // ⭐ START UPDATE PRODUCT SYNC LOGIC
                $image_public_url = "http://192.168.1.18/tenunloka/Product/uploads/" . $current_image_name; 
                
                $firebase_data = [
                    "product_id" => (int)$product_id,
                    "product_name" => $product_name,        
                    "category" => $category,          
                    "price" => (float)$price,
                    "quantity" => (int)$quantity,
                    "description" => $description,
                    "image" => $image_public_url, 
                    "staff_id" => $staff_id,
                    "status" => "pending",
                    "updated_at" => date('Y-m-d H:i:s')
                ];

                // ⭐ CRITICAL FIX #5: Use correct firebase_id for update
                $sync_result = sync_to_firebase($firebase_id, $firebase_data);
                
                // Update the MySQL sync status
                $sync_status_db = $sync_result['success'] ? 'synced' : 'error';
                $update_sync_status_sql = "UPDATE product SET sync_status = ?, synced_at = NOW() WHERE product_id = ?";
                $update_stmt = $conn->prepare($update_sync_status_sql);
                $update_stmt->bind_param("si", $sync_status_db, $product_id);
                $update_stmt->execute();
                $update_stmt->close();

                if ($sync_result['success']) {
                    echo "<script>alert('✅ Product updated and synced to Firebase!\\nFirebase ID: $firebase_id'); window.location.href='staffProduct.php';</script>";
                } else {
                    error_log("Firebase Sync Failure (Update): " . $sync_result['message']);
                    echo "<script>alert('⚠️ Product updated in MySQL but Firebase sync FAILED!\\n\\nError: " . htmlspecialchars($sync_result['message']) . "'); window.location.href='staffProduct.php';</script>";
                }
                // ⭐ END UPDATE PRODUCT SYNC LOGIC

            } else {
                echo "<script>alert('Failed to update product: " . $conn->error . "');</script>";
            }
        }
    }
}

// --- Handle Delete ---
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    $stmt = $conn->prepare("DELETE FROM product WHERE product_id=? AND staff_id=? AND status<>'approved'");
    $stmt->bind_param("ii", $delete_id, $staff_id);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Product deleted successfully!'); window.location.href='staffProduct.php';</script>";
}

// --- Fetch staff's products ---
$stmt = $conn->prepare("SELECT product_id, product_name, category, price, quantity, image, status, firebase_id, sync_status, source FROM product WHERE staff_id=? ORDER BY product_id DESC");
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Staff Dashboard | TenunLoka</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap');
    :root { --royal-yellow:#F5D042; --dark-yellow:#D4A418; --light-yellow:#FFF5D2; --rich-brown:#3A2D1C; }
    body { font-family: 'Poppins', sans-serif; background-color: #FFF9EA; color: var(--rich-brown); }
    .playfair { font-family: 'Playfair Display', serif; }
    .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
    .nav-item:hover { border-bottom: 3px solid var(--rich-brown); }
    .sidebar-item:hover { background-color: var(--light-yellow); }
    .sidebar-item { transition: background-color 0.3s; }
    .sidebar-item.active { background-color: var(--light-yellow); font-weight: 600; }
    .footer { background-color: var(--royal-yellow); color: var(--rich-brown); width: 100%; }
    .card { background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
    .card-header { border-bottom: 2px solid var(--dark-yellow); padding-bottom: 6px; margin-bottom: 12px; }
    img.product-img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; }
</style>
</head>
<body class="flex flex-col min-h-screen">

<header class="royal-gradient shadow-lg">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <img src="/Tenunloka/logo_tenun.png" alt="Logo" class="h-14">
            <span class="text-2xl font-semibold text-white playfair">TenunLoka Staff</span>
        </div>
        <nav class="hidden md:flex space-x-6 text-white font-medium text-lg">
            <span>Hello, <?= htmlspecialchars($staffName) ?> 👋</span>
        </nav>
    </div>
</header>

<div class="flex flex-1">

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
                    <a href="../Product/staffProduct.php" class="sidebar-item active flex items-center p-2 rounded-lg">
                        <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4m16 0l-1.5 9h-13L4 13" />
                        </svg>
                        Manage Products
                    </a>
                </li>
                <li>
                    <a href="../ManageOrder/ViewOrders.php" class="sidebar-item flex items-center p-2 rounded-lg">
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


    <div class="flex-1 container mx-auto px-6 py-6">

        <div class="card max-w-3xl mx-auto">
            <h2 class="text-xl font-semibold mb-4">Add / Edit Product</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" id="product_id" value="">
                <div class="mb-3"><label>Name</label><input type="text" name="product_name" id="product_name" class="w-full border p-2" required></div>
                <div class="mb-3"><label>Type (Imported/Local/Other)</label><input type="text" name="category" id="category" class="w-full border p-2" required></div>
                <div class="mb-3"><label>Price</label><input type="number" step="0.01" name="price" id="price" class="w-full border p-2" required></div>
                <div class="mb-3"><label>Quantity</label><input type="number" name="quantity" id="quantity" class="w-full border p-2" required></div>
                <div class="mb-3"><label>Description</label><textarea name="description" id="description" class="w-full border p-2" required></textarea></div>
                <div class="mb-3"><label>Image</label><input type="file" name="image" id="image" class="w-full border p-2"></div>
                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Save Product</button>
            </form>
        </div>

    <div class="card max-w-6xl mx-auto overflow-x-auto">
        <h2 class="text-xl font-semibold mb-4 playfair">Product List</h2>

        <table class="w-full border-collapse border text-sm">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Category</th>
                    <th class="border p-2">Price</th>
                    <th class="border p-2">Quantity</th>
                    <th class="border p-2">Source</th>
                    <th class="border p-2">Sync</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Firebase ID</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td class="border p-2"><?= $p['product_id'] ?></td>
                    <td class="border p-2"><?= htmlspecialchars($p['product_name']) ?></td>
                    <td class="border p-2"><?= htmlspecialchars($p['category']) ?></td>
                    <td class="border p-2"><?= number_format($p['price'], 2) ?></td>
                    <td class="border p-2"><?= $p['quantity'] ?></td>
                    <td class="border p-2 font-semibold text-xs <?= ($p['source'] == 'firebase') ? 'text-blue-600' : 'text-green-600' ?>">
                        <?= $p['source'] ?>
                    </td>
                    <td class="border p-2 text-xs <?= ($p['sync_status'] == 'synced') ? 'text-green-600' : (($p['sync_status'] == 'error') ? 'text-red-600' : 'text-yellow-600') ?>">
                        <?= $p['sync_status'] ?>
                    </td>
                    <td class="border p-2"><?= $p['status'] ?></td>
                    <td class="border p-2 text-xs"><code><?= substr($p['firebase_id'], 0, 10) ?>...</code></td>
                    <td class="border p-2">
                        <a href="?delete_id=<?= $p['product_id'] ?>" onclick="return confirm('Delete this product?');" class="text-red-600">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="10" class="p-2 text-sm text-gray-500">
                        **Note on Sync:** 'firebase' source = entries from Android app; 'mysql' = entries from this web form. 'Sync' status shows Firebase Realtime Database sync state.
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    </div>
</div>

<footer class="footer py-6 mt-auto">
    <div class="container mx-auto text-center text-sm">
        &copy; 2025 TenunLoka. All rights reserved.
    </div>
</footer>

</body>
</html>