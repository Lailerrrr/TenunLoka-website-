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
                    <img src= "/Tenunloka/logo baru.png" alt="TenunLoka Logo" class= "h-14">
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

       

    <main class="max-w-7xl mx-auto px-4 py-12">
        <section class="text-center mb-16 fade-in">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Discover Our Collections</h2>
            
            <div class="flex justify-center space-x-4 mb-8">
                <button id="filter-all" class="px-6 py-2 bg-amber-600 text-white font-semibold rounded-full hover:bg-amber-700 transition duration-300 active">All</button>
            </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="collections-grid">
            <!-- Collection Item 1 -->
            <div class="collection-card bg-white rounded-lg shadow-lg overflow-hidden fade-in" data-category="clothing">
                <div class="card-image-container">
                    <img src="/TenunLoka/soi melati.png" alt="Elegant Balinese tenun blouse for women with subtle earth-toned patterns, featuring hand-woven geometric designs in soft grays and beiges, suitable for casual or formal wear, photographed on a neutral background with natural lighting highlighting the fabric's texture" class="w-full h-64 object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <div class="image-fallback w-full h-64 hidden">Image Loading...</div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Soi Melati</h3>
                    <p class="text-gray-600 mb-4">Soi Camelia is a handwoven pouch made from traditional Tenun Pahang Diraja fabric, designed with elegant royal patterns.</p>
                    <span class="text-amber-600 font-bold">RM 198.00</span>
                    
                </div>
            </div>

            <!-- Collection Item 2 -->
            <div class="collection-card bg-white rounded-lg shadow-lg overflow-hidden fade-in" data-category="accessories">
                <div class="card-image-container">
                    <img src="/TenunLoka/kirana orked.png" alt=" kirana orked" class="w-full h-64 object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <div class="image-fallback w-full h-64 hidden">Image Loading...</div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Kirana Orked</h3>
                    <p class="text-gray-600 mb-4">Vibrant colors inspired by the rich heritage of Tenun craftsmanship.</p>
                    <span class="text-amber-600 font-bold">RM 38.50</span>
                </div>
            </div>

            <!-- Collection Item 3 -->
            <div class="collection-card bg-white rounded-lg shadow-lg overflow-hidden fade-in" data-category="home">
                <div class="card-image-container">
                    <img src="/TenunLoka/gajah.png" alt="gajah" class="w-full h-64 object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <div class="image-fallback w-full h-64 hidden">Image Loading...</div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Cendana Atira(K)/Gajah</h3>
                    <p class="text-gray-600 mb-4">Soft and durable, perfect for stylish home interiors.</p>
                    <span class="text-amber-600 font-bold">RM 38.50</span>
                </div>
            </div>

            <!-- Collection Item 4 -->
            <div class="collection-card bg-white rounded-lg shadow-lg overflow-hidden fade-in" data-category="clothing">
                <div class="card-image-container">
                    <img src="/TenunLoka/soi camelia.png" alt="Classic tenun long skirt with layered emerald green and cream striped patterns, tailored for comfortable movement, produced using sustainable weaving methods, modeled to show flowing silhouette in a garden backdrop with lush vegetation" class="w-full h-64 object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <div class="image-fallback w-full h-64 hidden">Image Loading...</div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Soi Camelia</h3>
                    <p class="text-gray-600 mb-4">Flowing design with natural dyes for an eco-friendly choice.</p>
                    <span class="text-amber-600 font-bold">RM 165.00</span>
                    
                </div>
            </div>

          

            <!-- Add more collection items as needed -->
        </section>
    </main>

   <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10">
        <div class="container mx-auto text-center text-sm">
            &copy; 2025 TenunLoka. All rights reserved.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const filterButtons = document.querySelectorAll('[id^="filter-"]');
            const collectionCards = document.querySelectorAll('.collection-card');

            menuToggle.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const filter = button.id.split('-')[1];
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    collectionCards.forEach(card => {
                        if (filter === 'all' || card.dataset.category === filter) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
</content>
</create_file>

