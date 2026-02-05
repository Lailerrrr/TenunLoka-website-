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
       
        .cart-badge {
            box-shadow: 0 0 0 2px white;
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
                    <img src="/Tenunloka/logo_tenun.png" alt="TenunLoka Logo" class="h-14">
                    <span class="text-2xl font-semibold text-white playfair ml-3">TenunLoka</span>
                </div>
               
                <div class="hidden md:flex items-center space-x-8">
          <a href="../Home/collection.php" class="nav-item text-white font-medium px-2 py-2">Collections</a>
          <a href="../Home/visitors.php" class="nav-item text-white font-medium px-2 py-2">Gallery</a>
          <a href="../Home/about.php" class="nav-item text-white font-medium px-2 py-2">About</a>
        </div>
               
                <div class="flex items-center space-x-4">
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- Include Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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
<a href="../Cart/homapge_cart.php" class="relative p-2 rounded-full hover:bg-yellow-600" title="View Cart">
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


    <!-- About Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6 md:px-20">
            <h2 class="text-4xl font-semibold playfair text-center mb-6">About TenunLoka</h2>
            <p class="text-lg text-gray-700 leading-relaxed text-center max-w-4xl mx-auto">
                <strong>TenunLoka</strong> is a modern digital system created to support and promote the rich legacy of Pusat Tenunan Diraja Pahang.
                With a commitment to preserving cultural heritage, TenunLoka bridges traditional handwoven textile craftsmanship with the digital era.
                This system empowers artisans, staff, and customers through seamless online features like product browsing, order placement, payment tracking, and more.
            </p>
            <div class="mt-12 flex flex-col md:flex-row gap-10 justify-center items-center">
                <img src="/tenunloka/fabrik.jpg" alt="Tenunan Image" class="w-full md:w-1/2 rounded-lg shadow-lg">
                <div class="text-left max-w-md">
                    <h3 class="text-2xl font-semibold playfair mb-4">Our Vision</h3>
                    <p class="text-gray-700 mb-6">
                        To become a leading digital gateway for promoting and preserving Pahang’s royal weaving art while enabling local artisans to reach broader audiences.
                    </p>
                    <h3 class="text-2xl font-semibold playfair mb-4">Our Mission</h3>
                    <ul class="list-disc list-inside text-gray-700 space-y-2">
                        <li>Preserve traditional weaving culture through modern technology.</li>
                        <li>Empower staff and weavers with efficient digital tools.</li>
                        <li>Provide customers with a smooth online shopping experience.</li>
                        <li>Showcase the uniqueness of Pahang's woven products globally.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
<section class="py-12 bg-[#FFF5D2]">
    <div class="container mx-auto px-6 md:px-20 text-center">
        <h2 class="text-3xl font-semibold playfair mb-4">Contact Us</h2>
        <p class="text-lg text-gray-800 mb-2">
            📞 Phone: <a href="tel:+6095384598" class="text-blue-700 hover:underline">+609-5384598</a>
        </p>
       
    </div>
</section>


    <!-- Footer -->
    <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10">
        <div class="container mx-auto text-center text-sm">
            &copy; 2025 TenunLoka. All rights reserved.
        </div>
    </footer>
</body>
</html>

               