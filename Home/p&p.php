<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Make sure body fills screen */
        }
       
        main {
            flex: 1; /* Push footer to bottom */
        }

        .playfair {
            font-family: 'Playfair Display', serif;
        }
       
        .royal-gradient {
            background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%);
        }
       
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
       
        .detail-banner {
            background: radial-gradient(circle at center, var(--royal-yellow) 0%, var(--dark-yellow) 100%);
        }
       
        .nav-item:hover {
            border-bottom: 3px solid var(--rich-brown);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="royal-gradient shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-14">
                    <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka</span>
                </div>
               
                <div class="hidden md:flex items-center space-x-8">
                    <a href="../Home/collection.php" class="nav-item text-white font-medium px-2 py-2">Collections</a>
                    <a href="../Home/visitors.php" class="nav-item text-white font-medium px-2 py-2">Gallery</a>
                    <a href="../Home/about.php" class="nav-item text-white font-medium px-2 py-2">About</a>
                </div>
               
                <div class="flex items-center space-x-4">
                    <!-- Search Form -->
                    <form action="action_page.php" method="GET" class="relative">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search..." 
                            class="pl-3 pr-10 py-1 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 text-sm"
                        >
                        <button 
                            type="submit" 
                            class="absolute right-1 top-1/2 transform -translate-y-1/2 p-1.5 rounded-full bg-yellow-500 hover:bg-yellow-600 text-white text-sm transition"
                        >
                            <i class="fa fa-search"></i>
                        </button>
                    </form>

                    <!-- Cart Icon -->
                    <a href="../Cart/cart.php" class="relative p-2 rounded-full hover:bg-yellow-600" title="View Cart">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </a>

                    <!-- Login Icon -->
                    <a href="../ManageLogin/login.php" class="p-2 rounded-full hover:bg-yellow-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden p-2 rounded-full hover:bg-yellow-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-10">
        <h1 class="text-3xl font-semibold text-center mb-8 playfair">Privacy Policy</h1>

        <h2 class="text-2xl font-semibold text-left mb-4 playfair">TenunLoka Privacy Policy</h2>
        <p class="mb-6">Welcome to TenunLoka's privacy and policy.</p>

        <p class="mb-6">We value your privacy and are committed to safeguarding your personal information. 
        This privacy policy (Policy) will explain how we handle your personal information when you visit our website as well as your privacy rights and how the law protects you.</p>

        <ul class="list-decimal list-inside mb-6">
            <li>WHO WE ARE</li>
            <li>THE DATA WE COLLECT ABOUT YOU</li>
            <li>HOW IS YOUR PERSONAL DATA COLLECTED?</li>
        </ul>

        <h3 class="text-2xl font-semibold mb-3 playfair">WHO WE ARE</h3>
        <p class="mb-6">The purpose of this policy is to ensure transparency, trust, and accountability...</p>

        <h3 class="text-2xl font-semibold mb-3 playfair">THE DATA WE COLLECT ABOUT YOU</h3>
        <p class="mb-6">At TenunLoka, we collect and process different types of personal information...</p>

        <h3 class="text-2xl font-semibold mb-3 playfair">HOW IS YOUR PERSONAL DATA COLLECTED?</h3>
        <p>We collect personal data through various methods to provide and improve our services...</p>
    </main>

   <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10">
        <div class="container mx-auto text-center text-sm">
            &copy; 2025 TenunLoka. All rights reserved.
        </div>
    </footer>

</body>
</html>
