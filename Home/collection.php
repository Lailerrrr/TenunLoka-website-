<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>New Arrivals - TenunLoka</title>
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
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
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
    <!-- Header (reuse your existing header here) -->
    <header class="royal-gradient shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <img src="/Tenunloka/logo baru.png" alt="TenunLoka Logo" class="h-14" />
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
                        />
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
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 text-white"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                            />
                        </svg>
                    </a>

                    <button class="md:hidden p-2 rounded-full hover:bg-yellow-600">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 text-white"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <h1 class="text-4xl font-semibold playfair mb-8 text-center text-rich-brown">New Arrivals</h1>

        <p class="text-center text-lg mb-12 max-w-3xl mx-auto text-rich-brown">
            Discover the latest exquisite handwoven pieces just arrived at TenunLoka. For pricing and inquiries, please contact us directly via WhatsApp.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            <!-- Product Card -->
            <article class="product-card bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-xl hover:-translate-y-2">
                <img
                    src="/Tenunloka/handbag.png"
                    alt="New Arrival Item 1"
                    class="w-full h-64 object-cover"
                />
                <div class="p-6">
                    <h2 class="text-xl font-semibold playfair mb-2 text-rich-brown">Royal Pahang Woven Handbag</h2>
                    <p class="text-sm text-gray-600 mb-4">Elevate your style with the elegance of tradition. Crafted from the exquisite Tenun Pahang Diraja fabric, this handbag blends heritage with modern charm. Perfect for both casual outings and special occasions carry a piece of royal legacy wherever you go.</p>
                   <button
            onclick="window.open('https://wa.me/601125608816?text=Hello%20TenunLoka,%20I%20would%20like%20to%20inquire%20about%20the%20Elegant%20Tenun%20Scarf.', '_blank')"
            class="w-full bg-yellow-400 hover:bg-yellow-500 text-rich-brown font-semibold py-2 rounded-full transition"
            aria-label="Contact via WhatsApp about Elegant Tenun Scarf"
        >
            Contact via WhatsApp
        </button>
                </div>
            </article>

            <article class="product-card bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-xl hover:-translate-y-2">
                <img
                    src="/Tenunloka/kain pasang.png"
                    alt="New Arrival Item 2"
                    class="w-full h-59 object-cover"
                />
                <div class="p-6">
                    <h2 class="text-xl font-semibold playfair mb-2 text-rich-brown">Unstitched Fabric Set</h2>
                    <p class="text-sm text-gray-600 mb-4">An unstitched fabric set made from authentic Tenun Pahang Diraja. Soft, durable, and beautifully woven with traditional motifs perfect for tailoring into elegant attire such as baju kurung or kebaya.</p>
                    <button
            onclick="window.open('https://wa.me/601125608816?text=Hello%20TenunLoka,%20I%20would%20like%20to%20inquire%20about%20the%20Elegant%20Tenun%20Scarf.', '_blank')"
            class="w-full bg-yellow-400 hover:bg-yellow-500 text-rich-brown font-semibold py-2 rounded-full transition"
            aria-label="Contact via WhatsApp about Elegant Tenun Scarf"
        >
            Contact via WhatsApp
        </button>
                </div>
            </article>

            <article class="product-card bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-xl hover:-translate-y-2">
                <img
                    src="/Tenunloka/kemeja.png"
                    alt="New Arrival Item 3"
                    class="w-full h-59 object-cover"
                />
                <div class="p-6">
                    <h2 class="text-xl font-semibold playfair mb-2 text-rich-brown">Shirt</h2>
                    <p class="text-sm text-gray-600 mb-4">A classic and versatile piece made from Tenun Pahang Diraja fabric. Perfect for formal events or casual wear, this shirt combines traditional craftsmanship with modern style. Comfortable, elegant, and timeless.</p>
                    <button
            onclick="window.open('https://wa.me/601125608816?text=Hello%20TenunLoka,%20I%20would%20like%20to%20inquire%20about%20the%20Elegant%20Tenun%20Scarf.', '_blank')"
            class="w-full bg-yellow-400 hover:bg-yellow-500 text-rich-brown font-semibold py-2 rounded-full transition"
            aria-label="Contact via WhatsApp about Elegant Tenun Scarf"
        >
            Contact via WhatsApp
        </button>
                </div>
            </article>
        </div>
    </main>

  <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10">
        <div class="container mx-auto text-center text-sm">
            &copy; 2025 TenunLoka. All rights reserved.
        </div>
    </footer>
</body>
</html>
