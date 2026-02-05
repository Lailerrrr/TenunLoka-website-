<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "tenunloka");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure hash
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];

    // Determine table and field names
    switch ($role) {
        case 'staff':
            $table = 'staff';
            $nameField = 'staff_name';
            $emailField = 'staff_Email';
            $passField = 'staff_password';
            $phoneField = 'staff_phoneNum';
            $roleField = 'staff_role';
            break;
        case 'customer':
            $table = 'customer';
            $nameField = 'cust_name';
            $emailField = 'cust_Email';
            $passField = 'cust_password';
            $phoneField = 'cust_phoneNum';
            $roleField = 'cust_role';
            break;
        case 'admin':
            $table = 'admin';
            $nameField = 'admin_name';
            $emailField = 'admin_Email';
            $passField = 'admin_password';
            $phoneField = 'admin_phoneNum';
            $roleField = 'admin_role';
            break;
        default:
            die("Invalid role selected.");
    }

    // Insert into selected table
    $stmt = $conn->prepare("INSERT INTO $table ($nameField, $emailField, $passField, $phoneField, $roleField) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $name, $email, $password, $phone, $role);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TenunLoka - Sign Up</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap');

    :root {
      --royal-yellow: #F5D042;
      --dark-yellow: #D4A418;
      --light-yellow: #FFF5D2;
      --rich-brown: #3A2D1C;
      --background-color: var(--light-yellow);
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--background-color);
      color: var(--rich-brown);
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: center;
      padding-top: 6rem; /* space for fixed header */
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

    .form-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgb(0 0 0 / 0.1);
      width: 100%;
      max-width: 480px;
      padding: 2.5rem 2rem 3rem;
      display: flex;
      flex-direction: column;
      margin-bottom: 80px;
    }

    .form-container h2 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      font-size: 2rem;
      margin-bottom: 1.5rem;
      color: var(--rich-brown);
      text-align: center;
      user-select: none;
    }

    label {
      font-weight: 600;
      font-size: 0.9rem;
      color: var(--rich-brown);
      display: block;
      margin-bottom: 0.4rem;
      user-select: none;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="tel"],
    select,
    textarea {
      width: 100%;
      padding: 0.65rem 1rem;
      border: 1.5px solid #d1d5db; /* Tailwind gray-300 */
      border-radius: 8px;
      font-size: 1rem;
      color: var(--rich-brown);
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      outline-offset: 2px;
      resize: vertical;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="tel"]:focus,
    select:focus,
    textarea:focus {
      border-color: var(--royal-yellow);
      box-shadow: 0 0 0 3px rgb(245 208 66 / 0.3);
      outline: none;
    }

    .login-button {
      margin-top: 1.8rem;
      background-color: var(--royal-yellow);
      color: var(--rich-brown);
      font-weight: 700;
      font-size: 1.1rem;
      padding: 0.85rem 0;
      border-radius: 10px;
      border: none;
      cursor: pointer;
      box-shadow: 0 6px 12px rgb(245 208 66 / 0.5);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      user-select: none;
      width: 100%;
    }

    .login-button:hover,
    .login-button:focus {
      background-color: var(--dark-yellow);
      box-shadow: 0 8px 20px rgb(212 164 24 / 0.7);
      outline: none;
      color: white;
    }

    .footer {
      text-align: center;
      padding: 1rem;
      width: 100%;
      margin-top: auto;
      color: var(--rich-brown);
      user-select: none;
    }

    .login-link {
      color: var(--dark-yellow);
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .login-link:hover,
    .login-link:focus {
      color: var(--rich-brown);
      text-decoration: underline;
      outline: none;
    }

    /* Responsive */
    @media (max-width: 480px) {
      .form-container {
        padding: 2rem 1.5rem 2.5rem;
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

  <!-- Sign Up Form -->
  <main class="flex justify-center w-full">
    <section class="form-container" role="main" aria-labelledby="signup-title">
      <h2 id="signup-title">Create Your Account</h2>
      <form method="POST" action="register.php" novalidate>
        <label for="role">Role</label>
        <select name="role" id="role" required aria-required="true">
          <option value="" disabled selected>Select Role</option>
          <option value="admin">Admin</option>
          <option value="staff">Staff</option>
          <option value="customer">Customer</option>
        </select>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required aria-required="true" placeholder="you@example.com" autocomplete="email" />

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required aria-required="true" placeholder="********" autocomplete="new-password" />

        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" required aria-required="true" placeholder="Your full name" />

        <label for="phone">Phone Number</label>
        <input type="tel" name="phone" id="phone" required aria-required="true" pattern="[0-9]{10,13}" title="Phone number must be 10-13 digits" placeholder="0123456789" />

        <label for="gender">Gender</label>
        <select name="gender" id="gender" required aria-required="true">
          <option value="" disabled selected>Select Gender</option>
          <option value="female">Female</option>
          <option value="male">Male</option>
        </select>

        <label for="address">Address</label>
        <textarea name="address" id="address" rows="3" required aria-required="true" placeholder="Your address"></textarea>

        <button type="submit" class="login-button" aria-label="Sign Up">Sign Up</button>
      </form>

      <div class="mt-4 text-center">
        <p class="text-sm">
          Already have an account? 
          <a href="login.php" class="login-link" tabindex="0">Login</a>
        </p>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer bg-[#F5D042] text-rich-brown">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
    </div>
  </footer>
</body>
</html>