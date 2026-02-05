<?php
session_start();

$con = mysqli_connect("localhost", "root", "", "tenunloka");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roleInput = strtolower(trim($_POST['role']));
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    // Table & column mappings
    switch ($roleInput) {
        case 'admin':
            $table = 'admin';
            $idColumn = 'admin_id';
            $nameColumn = 'admin_name';
            $emailColumn = 'admin_Email';
            $passColumn = 'admin_password';
            $homePage = '../Home/adminPage.php';
            $sessionIdKey = 'admin_id';
            break;
        case 'staff':
            $table = 'staff';
            $idColumn = 'staff_id';
            $nameColumn = 'staff_name';
            $emailColumn = 'staff_Email';
            $passColumn = 'staff_password';
            $homePage = '../Home/staffPage.php';
            $sessionIdKey = 'staff_id';
            break;
        case 'customer':
            $table = 'customer';
            $idColumn = 'cust_id';
            $nameColumn = 'cust_name';
            $emailColumn = 'cust_Email';
            $passColumn = 'cust_password';
            $homePage = '../Home/custPage.php';
            $sessionIdKey = 'cust_id';
            break;
        default:
            $error = "Invalid role selected.";
    }

    if (!$error) {
        // Fetch user by email
        $stmt = $con->prepare("SELECT $idColumn, $nameColumn, $emailColumn, $passColumn FROM $table WHERE $emailColumn = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row[$passColumn])) {
                // ✅ Set role-specific session keys
                $_SESSION[$sessionIdKey] = $row[$idColumn]; // admin_id / staff_id / cust_id
                $_SESSION['role'] = $roleInput;
                $_SESSION['name'] = $row[$nameColumn];
                $_SESSION['email'] = $row[$emailColumn];

                header("Location: $homePage");
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No user found with that email.";
        }

        $stmt->close();
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TenunLoka - Login</title>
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
      background-color: var(--light-yellow); /* Changed to solid light yellow */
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
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1rem;
      padding-top: 100px; /* space for fixed header */
    }

    .login-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgb(0 0 0 / 0.1);
      width: 100%;
      max-width: 420px;
      padding: 2.5rem 2rem 3rem;
      display: flex;
      flex-direction: column;
    }

    .login-card h2 {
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

    select, input[type="email"], input[type="password"] {
      width: 100%;
      padding: 0.65rem 1rem;
      border: 1.5px solid #d1d5db; /* Tailwind gray-300 */
      border-radius: 8px;
      font-size: 1rem;
      color: var(--rich-brown);
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      outline-offset: 2px;
    }

    select:focus, input[type="email"]:focus, input[type="password"]:focus {
      border-color: var(--royal-yellow);
      box-shadow: 0 0 0 3px rgb(245 208 66 / 0.3);
      outline: none;
    }

    .checkbox-container {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.9rem;
      color: var(--rich-brown);
      user-select: none;
    }

    .checkbox-container input[type="checkbox"] {
      width: 18px;
      height: 18px;
      accent-color: var(--royal-yellow);
      cursor: pointer;
    }

    .forgot-password {
      font-size: 0.9rem;
      color: var(--dark-yellow);
      font-weight: 600;
      cursor: pointer;
      user-select: none;
      transition: color 0.3s ease;
      text-decoration: none;
    }

    .forgot-password:hover,
    .forgot-password:focus {
      color: var(--rich-brown);
      outline: none;
      text-decoration: underline;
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
      width: 100%; /* Make button full width */
    }

    .login-button:hover,
    .login-button:focus {
      background-color: var(--dark-yellow);
      box-shadow: 0 8px 20px rgb(212 164 24 / 0.7);
      outline: none;
      color: white;
    }

    .error-message {
      margin-top: 1rem;
      background-color: #fee2e2; /* red-100 */
      color: #b91c1c; /* red-700 */
      padding: 0.75rem 1rem;
      border-radius: 8px;
      font-weight: 600;
      text-align: center;
      user-select: none;
      box-shadow: 0 2px 6px rgb(185 28 28 / 0.3);
    }

    .signup-text {
      margin-top: 1.8rem;
      font-size: 0.95rem;
      text-align: center;
      color: var(--rich-brown);
      user-select: none;
    }

    .signup-text a {
      color: var(--dark-yellow);
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .signup-text a:hover,
    .signup-text a:focus {
      color: var(--rich-brown);
      text-decoration: underline;
      outline: none;
    }

    /* Responsive */
    @media (max-width: 480px) {
      .login-card {
        padding: 2rem 1.5rem 2.5rem;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="container mx-auto flex items-center">
      <img src="/TenunLoka/logo_tenun.png" alt="TenunLoka Logo" class="h-14" />
      <span class="logo-text ml-3">TenunLoka</span>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <section class="login-card" role="main" aria-labelledby="login-title">
      <h2 id="login-title">Login to TenunLoka</h2>
      <form method="POST" action="" novalidate>
        <div class="mb-5">
          <label for="role">Role</label>
          <select name="role" id="role" required aria-required="true" aria-describedby="role-desc">
            <option value="" disabled selected>Select your role</option>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="customer">Customer</option>
          </select>
        </div>

        <div class="mb-5">
          <label for="email">Email</label>
          <input type="email" name="email" id="email" required aria-required="true" placeholder="you@example.com" autocomplete="username" />
        </div>

        <div class="mb-5">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" required aria-required="true" placeholder="********" autocomplete="current-password" />
        </div>

        <div class="flex justify-between items-center mb-5">
          <label class="checkbox-container" for="remember">
            <input type="checkbox" id="remember" name="remember" />
            Remember me
          </label>
          <a href="../ManageLogin/forgotPassword.php" class="forgot-password" tabindex="0">Forgot your password?</a>
        </div>

        <button type="submit" class="login-button" aria-label="Login to TenunLoka">Login</button>
      </form>

      <?php if (!empty($error)) : ?>
        <div class="error-message" role="alert" aria-live="assertive">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <p class="signup-text">
        Don't have an account? 
        <a href="register.php" tabindex="0">Sign Up</a>
      </p>
    </section>
  </main>

  <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10 select-none">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
    </div>
  </footer>
</body>
</html>