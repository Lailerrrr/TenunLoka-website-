<?php
// sync_pending.php
require __DIR__ . "/../Product/sync_mysql_to_firebase.php";

$mysqli = new mysqli('localhost','root','','tenunloka');
if ($mysqli->connect_error) {
    echo "MySQL connect error: ".$mysqli->connect_error."\n";
    exit(1);
}

// get pending rows (adjust column names if different)
$sql = "SELECT product_id FROM product WHERE sync_status <> 'synced' OR sync_status IS NULL LIMIT 100";
$res = $mysqli->query($sql);
if (!$res) {
    echo "Query failed: " . $mysqli->error . "\n";
    exit(1);
}

$rows = $res->fetch_all(MYSQLI_ASSOC);
if (empty($rows)) {
    echo "No pending rows.\n";
    exit(0);
}

foreach ($rows as $r) {
    $pid = (int)$r['product_id'];
    echo "Syncing product_id={$pid} ... ";
    $out = sync_product_to_firebase($mysqli, $pid, null);
    if (!empty($out['success'])) {
        echo "OK firebase_id={$out['firebase_id']}\n";
    } else {
        echo "FAILED: " . ($out['message'] ?? 'unknown') . "\n";
    }
}

$mysqli->close();
