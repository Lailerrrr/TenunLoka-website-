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
    min-height: 100vh;
    margin: 0;
}

.playfair { font-family: 'Playfair Display', serif; }

.royal-gradient {
    background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%);
}

.nav-item:hover { border-bottom: 3px solid var(--rich-brown); }

p { color: var(--rich-brown); }

.footer {
    margin-top: auto;
    padding: 1rem;
    background-color: var(--royal-yellow);
    color: var(--rich-brown);
    text-align: center;
    font-size: 0.9rem;
}
</style>
</head>
<body>
  <!-- Header -->
    <header class="royal-gradient shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-12 h-12 -center justify-center">
                       
                        </svg>
                    </div>
                    <img src= "/Tenunloka/logo baru.png" alt="TenunLoka Logo" class= "h-14">
                    <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka</span>
                </div>
               
                <div class="hidden md:flex items-center space-x-8">
          <a href="../Home/collection.php" class="nav-item text-white font-medium px-2 py-2">Collections</a>
          <a href="../Home/visitors.php" class="nav-item text-white font-medium px-2 py-2">Gallery</a>
          <a href="../Home/about.php" class="nav-item text-white font-medium px-2 py-2">About</a>
        </div>
               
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
                    <a href="../ManageLogin/login.php" class="p-2 rounded-full hover:bg-yellow-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </a>


                    <button class="md:hidden p-2 rounded-full hover:bg-yellow-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

<!-- Main Content -->
<main class="container mx-auto px-4 py-10 flex-1">
    <h1 class="text-3xl font-semibold text-center mb-8 playfair">Heritage Weaves</h1>

    <div id="heritage" class="mb-20 scroll-mt-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <img src="/TenunLoka/heritage.jpg" 
                     alt="Traditional handloom weaving process" 
                     class="rounded-lg shadow-lg w-full h-96 object-cover"
                     onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'bg-amber-100 h-96 rounded-lg flex items-center justify-center\'><p class=\'text-amber-800 text-lg\'>Heritage Weaves Collection Image</p></div>'">
            </div>
            <div>
                <h3 class="playfair text-2xl md:text-3xl font-bold text-amber-800 mb-4">Heritage Weaves</h3>
                <p class="mb-6">
                    Experience the timeless beauty of traditional weaving techniques passed down through generations. 
                    Each piece tells a story of cultural heritage and meticulous craftsmanship.
                </p>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-amber-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-amber-800 mb-2">Traditional Patterns</h4>
                        <p class="text-sm">Ancient motifs and symbolic designs</p>
                    </div>
                    <div class="bg-amber-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-amber-800 mb-2">Natural Fibers</h4>
                        <p class="text-sm">100% organic cotton and silk</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Footer -->
<footer class="footer">
    &copy; 2025 TenunLoka. All rights reserved.
</footer>
</body>
</html>

