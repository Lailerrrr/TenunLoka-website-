<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TenunLoka - Forgot Password</title>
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
      background-color: var(--light-yellow);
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
      padding-top: 100px;
    }

    .forgot-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgb(0 0 0 / 0.1);
      width: 100%;
      max-width: 420px;
      padding: 2.5rem 2rem 3rem;
      display: flex;
      flex-direction:  column;
    }

    .forgot-card h2 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      font-size: 2rem;
      margin-bottom: 1.5rem;
      color: var(--rich-brown);
      text-align: center;
      user-select: none;
    }

    .forgot-card p {
      font-size: 1rem;
      color: var(--rich-brown);
      text-align: center;
      margin-bottom: 2rem;
      line-height: 1.5;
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

    input[type="email"] {
      width: 100%;
      padding: 0.65rem 1rem;
      border: 1.5px solid #d1d5db;
      border-radius: 8px;
      font-size: 1rem;
      color: var(--rich-brown);
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      outline-offset: 2px;
    }

    input[type="email"]:focus {
      border-color: var(--royal-yellow);
      box-shadow: 0 0 0 3px rgb(245 208 66 / 0.3);
      outline: none;
    }

    .reset-button {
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

    .reset-button:hover,
    .reset-button:focus {
      background-color: var(--dark-yellow);
      box-shadow: 0 8px 20px rgb(212 164 24 / 0.7);
      outline: none;
      color: white;
    }

    .error-message {
      margin-top: 1rem;
      background-color: #fee2e2;
      color: #b91c1c;
      padding: 0.75rem 1rem;
      border-radius: 8px;
      font-weight: 600;
      text-align: center;
      user-select: none;
      box-shadow: 0 2px 6px rgb(185 28 28 / 0.3);
    }

    .success-message {
      margin-top: 1rem;
      background-color: #d1fae5;
      color: #065f46;
      padding: 0.75rem 1rem;
      border-radius: 8px;
      font-weight: 600;
      text-align: center;
      user-select: none;
      box-shadow: 0 2px 6px rgb(6 95 70 / 0.3);
    }

    .back-link {
      margin-top: 1.8rem;
      font-size: 0.95rem;
      text-align: center;
      color: var(--rich-brown);
      user-select: none;
    }

    .back-link a {
      color: var(--dark-yellow);
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .back-link a:hover,
    .back-link a:focus {
      color: var(--rich-brown);
      text-decoration: underline;
      outline: none;
    }

    /* Responsive */
    @media (max-width: 480px) {
      .forgot-card {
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

  <main>
    <div class="forgot-card">
      <h2>Forgot Password?</h2>
      <p>Enter your email address and we'll send you a link to reset your password.</p>
      
      <form id="forgotForm">
        <div>
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" required placeholder="Enter your email" />
        </div>
        
        <button type="submit" class="reset-button">Send Reset Link</button>
      </form>
      
      <div id="message" class="hidden"></div>
      
      <div class="back-link">
        <a href="../ManageLogin/login.php">Back to Login</a>
      </div>
    </div>
  </main>

    <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10 select-none">
    <div class="container mx-auto text-center text-sm max-w-5xl">
      &copy; <?= date('Y') ?> TenunLoka. All rights reserved.
    </div>
  </footer>


  <script>
    const form = document.getElementById('forgotForm');
    const messageDiv = document.getElementById('message');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const email = document.getElementById('email').value;
      
      // Simulate form submission (replace with actual backend call)
      if (email) {
        messageDiv.className = 'success-message';
        messageDiv.textContent = 'Reset link sent to your email!';
        messageDiv.classList.remove('hidden');
        form.reset();
      } else {
        messageDiv.className = 'error-message';
        messageDiv.textContent = 'Please enter a valid email address.';
        messageDiv.classList.remove('hidden');
      }
      
      // Hide message after 5 seconds
      setTimeout(() => {
        messageDiv.classList.add('hidden');
      }, 5000);
    });
  </script>
</body>
</html>