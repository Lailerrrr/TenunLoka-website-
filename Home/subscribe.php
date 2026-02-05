<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "tenunloka");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format'); window.history.back();</script>";
        exit;
    }

    // Insert email into database
    $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        echo "<script>alert('Thank you for subscribing!'); window.location.href='../Home/homepage.php';</script>";
    } else {
        echo "<script>alert('You are already subscribed!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
