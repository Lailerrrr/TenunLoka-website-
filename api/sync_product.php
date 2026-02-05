<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');

// 1. DATABASE CONFIG
$conn = new mysqli("localhost", "root", "", "tenunloka");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

// 2. FIREBASE CONFIG
define("FIREBASE_URL", "https://pusattenunan-b90c4-default-rtdb.asia-southeast1.firebasedatabase.app");

// 3. CAPTURE DATA FROM ANDROID
$firebase_id     = $_POST['firebase_id'] ?? '';
$eventName       = $_POST['eventName'] ?? '';
$productType     = $_POST['productType'] ?? '';
$imageUrl        = $_POST['imageUrl'] ?? '';
$location        = $_POST['location'] ?? '';
$productTime     = $_POST['productTime'] ?? '';
$productDate     = $_POST['productDate'] ?? '';
$organizer       = $_POST['organizer'] ?? '';
$contactNo       = $_POST['contactNo'] ?? '';
$inventoryStatus = $_POST['inventoryStatus'] ?? '';
$price           = $_POST['price'] ?? 0;
$quantity        = $_POST['quantity'] ?? 0;

if (empty($firebase_id)) {
    echo json_encode(["success" => false, "message" => "No Firebase ID received"]);
    exit;
}

// 4. SAVE TO MYSQL
$sql = "INSERT INTO product (firebase_id, product_name, category, price, quantity, description, image, status, organizer, contact_no, product_date, product_time) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("sssdssssssss", 
        $firebase_id, $eventName, $productType, $price, $quantity, 
        $location, $imageUrl, $inventoryStatus, $organizer, 
        $contactNo, $productDate, $productTime
    );

    if ($stmt->execute()) {
        // MYSQL SUCCESS -> NOW SYNC TO FIREBASE
        $firebaseData = [
            "eventName"       => $eventName,
            "productType"     => $productType,
            "price"           => (string)$price,
            "quantity"        => (string)$quantity,
            "location"        => $location,
            "imageUrl"        => $imageUrl,
            "inventoryStatus" => $inventoryStatus,
            "source"          => "mysql_sync"
        ];

        $fbResult = syncToFirebase($firebase_id, $firebaseData);

        if ($fbResult) {
            echo json_encode(["success" => true, "message" => "Synced to MySQL & Firebase!"]);
        } else {
            echo json_encode(["success" => true, "message" => "Saved to MySQL, but Firebase sync failed."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "MySQL Error: " . $stmt->error]);
    }
    $stmt->close();
}
$conn->close();

// HELPER FUNCTION
function syncToFirebase($id, $data) {
    $url = FIREBASE_URL . "/products/" . $id . ".json";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($httpCode == 200);
}
?>