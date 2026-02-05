<?php
// run_sync_test.php
require __DIR__ . "/../Product/sync_mysql_to_firebase.php";
 
$mysqli = new mysqli('localhost', 'root', '', 'tenunloka');
if ($mysqli->connect_error) {
    echo "MySQL connect error: " . $mysqli->connect_error . PHP_EOL;
    exit(1);
}

// EDIT: set the product_id you want to test
$test_mysql_product_id = 93; // <-- change to real product_id from MySQL

$result = sync_product_to_firebase($mysqli, $test_mysql_product_id, null);
echo "Result:\n";
var_export($result);
echo "\n";
$mysqli->close();
