<?php
session_start();

// Database connection (matching your login.php style)
$con = mysqli_connect("localhost", "root", "", "tenunloka");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
if (!isset($_SESSION['role'])) {
    header("Location: login.php?error=not_logged_in");
    exit();
}

$role = strtolower($_SESSION['role']); // Ensure lowercase for consistency
$user_id = null;

// Dynamically get user_id from role-specific session key (matching your login.php)
switch ($role) {
    case 'admin':
        $user_id = $_SESSION['admin_id'] ?? null;
        break;
    case 'staff':
        $user_id = $_SESSION['staff_id'] ?? null;
        break;
    case 'customer':
        $user_id = $_SESSION['cust_id'] ?? null;
        break;
    default:
        // Invalid role
        session_destroy(); // Clean up invalid session
        header("Location: login.php?error=invalid_role");
        exit();
}

if (!$user_id || !is_numeric($user_id)) {
    // User ID not set or invalid
    session_destroy();
    header("Location: login.php?error=invalid_session");
    exit();
}

// Table & column mappings (matching your login.php style)
$table = '';
$prefix = '';
$id_column = '';
$name_column = '';
$phone_column = '';
$email_column = '';
$password_column = '';

switch ($role) {
    case 'admin':
        $table = 'admin';
        $prefix = 'admin_';
        $id_column = 'admin_id';
        $name_column = 'admin_name';
        $phone_column = 'admin_phoneNum';
        $email_column = 'admin_Email';
        $password_column = 'admin_password';
        break;
    case 'staff':
        $table = 'staff';
        $prefix = 'staff_';
        $id_column = 'staff_id';
        $name_column = 'staff_name';
        $phone_column = 'staff_phoneNum';
        $email_column = 'staff_Email';
        $password_column = 'staff_password';
        break;
    case 'customer':
        $table = 'customer';
        $prefix = 'cust_';
        $id_column = 'cust_id';
        $name_column = 'cust_name';
        $phone_column = 'cust_phoneNum';
        $email_column = 'cust_Email';
        $password_column = 'cust_password';
        break;
    default:
        session_destroy();
        header("Location: login.php?error=invalid_role");
        exit();
}

// Fetch current user data
$sql = "SELECT * FROM `$table` WHERE `$id_column` = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

if (!$user_data) {
    session_destroy();
    header("Location: login.php?error=user_not_found");
    exit();
}

$current_name = $user_data[$name_column];
$current_phone = $user_data[$phone_column];
$current_email = $user_data[$email_column];
$current_role = $user_data[$prefix . 'role']; // Role from DB (not editable)

// Handle form submission
$message = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = trim($_POST['name']);
    $new_phone = trim($_POST['phone']);
    $new_email = trim($_POST['email']);
    $new_password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation
    if (empty($new_name) || empty($new_phone) || empty($new_email)) {
        $error = "Name, phone, and email are required.";
    } elseif (!empty($new_password) && $new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check if email is unique (excluding current user)
        $check_sql = "SELECT `$id_column` FROM `$table` WHERE `$email_column` = ? AND `$id_column` != ?";
        $check_stmt = $con->prepare($check_sql);
        $check_stmt->bind_param("si", $new_email, $user_id);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) {
            $error = "Email already in use by another user.";
        } else {
            // Prepare update query
            $update_sql = "UPDATE `$table` SET `$name_column` = ?, `$phone_column` = ?, `$email_column` = ?";
            $params = [$new_name, $new_phone, $new_email];
            $types = "sis";

            if (!empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_sql .= ", `$password_column` = ?";
                $params[] = $hashed_password;
                $types .= "s";
            }

            $update_stmt = $con->prepare($update_sql);
            $update_stmt->bind_param($types, ...$params);

            if ($update_stmt->execute()) {
                // Update session variables (matching your login.php)
                $_SESSION['name'] = $new_name;
                $_SESSION['email'] = $new_email;
                // Re-set role-specific ID to ensure it's still there
                switch ($role) {
                    case 'admin':
                        $_SESSION['admin_id'] = $user_id;
                        break;
                    case 'staff':
                        $_SESSION['staff_id'] = $user_id;
                        break;
                    case 'customer':
                        $_SESSION['cust_id'] = $user_id;
                        break;
                }
                $_SESSION['role'] = $role;

                $message = "Profile updated successfully.";
                // Refresh user data for display
                $stmt->execute();
                $user_data = $stmt->get_result()->fetch_assoc();
                $current_name = $new_name;
                $current_phone = $new_phone;
                $current_email = $new_email;
            } else {
                $error = "Error updating profile. Please try again.";
            }
        }
        $check_stmt->close();
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TenunLoka</title>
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
      background-color: #FFF9EA;
      color: var(--rich-brown);
    }

    .playfair {
      font-family: 'Playfair Display', serif;
    }

    .royal-gradient {
      background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%);
    }

    .nav-item:hover {
      border-bottom: 3px solid var(--rich-brown);
    }

    .sidebar-item:hover {
      background-color: var(--light-yellow);
    }

    .sidebar-item {
      transition: background-color 0.3s;
    }

    .sidebar-item.active {
      background-color: var(--light-yellow);
      font-weight: 600;
    }

    .footer {
      background-color: var(--royal-yellow);
      color: var(--rich-brown);
    }

    .card {
      background-color: white;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .card-header {
      border-bottom: 2px solid var(--dark-yellow);
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FFF9EA]">

<!-- Header -->
<header class="royal-gradient shadow-lg">
  <div class="container mx-auto px-6 py-4">
    <div class="flex items-center justify-between">
      <div class="flex items-center space-x-2">
        <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-14">
        <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka</span>
</div>


</header>


  <!-- Layout wrapper -->
  <div class="flex flex-1">


    
    <main class="flex-1 p-10 bg-[#FFF9EA]">
  <section class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8 border border-yellow-100">
    <h2 class="text-3xl font-bold text-center playfair mb-6 text-[var(--rich-brown)]">Edit Profile</h2>

    <div class="text-center text-sm mb-6">
      <span class="px-4 py-2 bg-[var(--light-yellow)] rounded-full font-semibold text-[var(--dark-yellow)]">
        Role: <?php echo htmlspecialchars(ucfirst($current_role)); ?>
      </span>
    </div>

    <?php if ($message): ?>
      <div class="mb-4 p-3 rounded-lg text-green-800 bg-green-100 border border-green-300 text-sm text-center">
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="mb-4 p-3 rounded-lg text-red-800 bg-red-100 border border-red-300 text-sm text-center">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="" class="space-y-5">
      <div>
        <label for="name" class="block text-sm font-semibold text-[var(--rich-brown)] mb-1">Full Name</label>
        <input type="text" id="name" name="name"
          value="<?php echo htmlspecialchars($current_name); ?>"
          class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--dark-yellow)]"
          required>
      </div>

      <div>
        <label for="phone" class="block text-sm font-semibold text-[var(--rich-brown)] mb-1">Phone Number</label>
        <input type="text" id="phone" name="phone"
          value="<?php echo htmlspecialchars($current_phone); ?>"
          class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--dark-yellow)]"
          required>
      </div>

      <div>
        <label for="email" class="block text-sm font-semibold text-[var(--rich-brown)] mb-1">Email Address</label>
        <input type="email" id="email" name="email"
          value="<?php echo htmlspecialchars($current_email); ?>"
          class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--dark-yellow)]"
          required>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label for="password" class="block text-sm font-semibold text-[var(--rich-brown)] mb-1">New Password</label>
          <input type="password" id="password" name="password"
            placeholder="Leave blank to keep current"
            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--dark-yellow)]">
        </div>
        <div>
          <label for="confirm_password" class="block text-sm font-semibold text-[var(--rich-brown)] mb-1">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password"
            placeholder="Confirm new password"
            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--dark-yellow)]">
        </div>
      </div>

      <div class="pt-4 text-center">
        <button type="submit"
          class="px-8 py-3 bg-[var(--royal-yellow)] hover:bg-[var(--dark-yellow)] text-[var(--rich-brown)] font-semibold rounded-lg shadow-md transition-all">
          Update Profile
        </button>
      </div>
    </form>

        <div class="text-center mt-6">
      <a href="<?php echo ($role == 'admin' ? '../Home/adminPage.php' : ($role == 'staff' ? '../Home/staffPage.php' : '../Home/custPage.php')); ?>"
        class="text-[var(--dark-yellow)] hover:underline font-medium">
        ← Back to Dashboard
      </a>
    </div>
  </section>
</main>
</div> <!-- end of layout wrapper -->

<!-- Footer -->
<footer class="bg-[#F5D042] text-[var(--rich-brown)] py-6 mt-auto w-full">
  <div class="container mx-auto text-center text-sm max-w-5xl">
    &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
  </div>
</footer>

</body>
</html>
