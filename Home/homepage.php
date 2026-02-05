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

<?php
if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Logout Success</title>
        <style>
            /* Corporate-style CSS for the success message */
            .success-message {
                background-color: #ecfdf5; /* Soft, corporate green for success */
                color: #047857; /* Darker green for text, ensuring good contrast */
                padding: 20px;
                margin: 20px auto;
                width: 90%;
                max-width: 600px;
                border-radius: 8px;
                border: 1px solid #a7f3d0;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                font-family: 'Segoe UI', Arial, sans-serif;
                font-size: 16px;
                font-weight: 500;
                text-align: center;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .success-message svg {
                margin-right: 10px;
                width: 24px;
                height: 24px;
                fill: #047857;
            }
        </style>
    </head>
    <body>
        <div class="success-message">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/>
            </svg>
            You have logged out successfully.
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(() => {
                    const msg = document.querySelector('.success-message');  // Updated selector for reliability
                    if (msg) {
                        msg.style.display = 'none';  // Hide the element
                    } else {
                        console.log('Success message not found; nothing to hide.');
                    }
                }, 4000);  // Wait for 4 seconds
            });
        </script>
    </body>
    </html>
    <?php
}
?>


    <!-- Header -->
    <header class="royal-gradient shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-12 h-12 -center justify-center">
                       
                        </svg>
                    </div>
                    <img src= "/Tenunloka/logo_tenun.png" alt="TenunLoka Logo" class= "h-14">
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


    <!-- Hero Section -->
    <section class="detail-banner py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 text-center">
                    <h2 class="playfair text-4xl md:text-5xl font-bold text-white mb-4">Authentic Pahang Weaves Crafted with Tradition</h2>
                    <p class="text-white text-lg mb-6">Pahang woven fabrics are being made in traditional ways to maintain their heritage.  These wonderful traditional works continue to grow, gaining high praise for their unique and appealing designs, which have captured the hearts of textile collectors and fashion fans all over the world.</p>
                    <button  onclick="window.location.href='explore.php'" 
                    class="bg-white text-yellow-800 px-6 py-3 rounded-full font-bold hover:bg-gray-100 transition duration-300">Explore Collections</button>
                </div>
                <div class="md:w-1/2">
                    <img src="/TenunLoka/tenun.jpg" alt="Traditional handwoven royal tenun fabric displayed elegantly with golden threads shimmering" class="rounded-lg shadow-xl border-4 border-white">
                </div>
            </div>
        </div>
    </section>




<!-- Featured Collections -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="playfair text-3xl font-bold text-yellow-800 mb-2">Royal Collections</h2>
                <div class="w-20 h-1 bg-yellow-500 mx-auto"></div>
            </div>
           
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Product Card 1 -->
                <div class="product-card bg-white rounded-lg overflow-hidden shadow-md transition duration-300">
                    <div class="relative">
                        <img src= "/TenunLoka/soi camelia.png" alt="Soi Camelia" class="w-full max-h-60 object-cover mb-4"" />
                        <div class="absolute top-2 right-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded">
                            Limited Edition
                        </div>
                    </div>
                    <div class="p-4">
                       
                        <h3 class="playfair text-xl font-semibold mb-2">Soi Camelia</h3>
                        <p class="text-gray-600 mb-3">Soi Camelia is a handwoven pouch made from traditional Tenun Pahang Diraja fabric, designed with elegant royal patterns.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-yellow-700 font-bold">RM 165.00</span>
                            <button class="text-yellow-500 hover:text-yellow-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
               
                <!-- Product Card 2 -->
                <div class="product-card bg-white rounded-lg overflow-hidden shadow-md transition duration-300">
                    <div class="relative">
                        <img src="/TenunLoka/soi melati.png" alt="Soi Melati" class="w-full max-h-60 object-cover mb-4" />

                    </div>
                    <div class="p-4">
                        <h3 class="playfair text-xl font-semibold mb-2">Soi Melati</h3>
                        <p class="text-gray-600 mb-3">Soi Melati showcases timeless beauty with its traditional weaving and soft, elegant design inspired by royal heritage.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-yellow-700 font-bold">RM 198.00</span>
                            <button class="text-yellow-500 hover:text-yellow-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
               
                <!-- Product Card 3 -->
                <div class="product-card bg-white rounded-lg overflow-hidden shadow-md transition duration-300">
                    <div class="relative">
                        <img src= "/TenunLoka/soi juwita.png" alt="Soi Juwita" class="w-full max-h-60 object-cover mb-4" />
                        <div class="absolute top-2 right-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded">
                            New Arrival
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="playfair text-xl font-semibold mb-2">Soi Juwita</h3>
                        <p class="text-gray-600 mb-3">Soi Juwita is an elegant envelope clutch, handwoven with intricate patterns that reflect the charm of royal tradition.</p>




<div class="flex justify-between items-center">
                            <span class="text-yellow-700 font-bold">RM 242.00</span>
                            <button class="text-yellow-500 hover:text-yellow-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
               
                <!-- Product Card 4 -->
                <div class="product-card bg-white rounded-lg overflow-hidden shadow-md transition duration-300">
                    <div class="relative">
                        <img src= "/TenunLoka/kirana orked.png" alt="Kirana Orked" class="w-full max-h-60 object-cover mb-4" />
                    </div>
                    <div class="p-4">
                        <h3 class="playfair text-xl font-semibold mb-2">Kirana Orked</h3>
                        <p class="text-gray-600 mb-3">Kirana Orked is a Kotak A04-style box, wrapped in traditional Tenun Pahang Diraja fabric with a refined and timeless design</p>
                        <div class="flex justify-between items-center">
                            <span class="text-yellow-700 font-bold">RM 38.50</span>
                            <button class="text-yellow-500 hover:text-yellow-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </section>

<!-- Craftsmanship Section -->
    <section class="py-16 bg-yellow-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0">
                   
                    <img src= "/TenunLoka/pembuatan.jpg" alt="pembuatan" class="w-full h-[400px] object-cover mb-4" />
                </div>
                <div class="md:w-1/2 md:pl-12">
                    <h2 class="playfair text-3xl font-bold text-yellow-800 mb-4">Tenun Pahang Diraja is a Precious Heritage that Must be Preserved</h2>
                    <p class="text-gray-700 mb-6">Each TenunLoka fabric is meticulously crafted by master artisans preserving centuries-old techniques. Our collections are directly sourced from royal workshops, ensuring authenticity and exceptional quality.</p>
                   
                    <div class="space-y-4 mb-6">
                        <div class="flex items-start">
                            <div class="bg-yellow-100 p-2 rounded-full mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Authentic Royal Designs</h4>
                                <p class="text-gray-600">Patterns approved by palace heritage councils</p>
                            </div>
                        </div>
                       
                        <div class="flex items-start">
                            <div class="bg-yellow-100 p-2 rounded-full mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Natural Materials</h4>
                                <p class="text-gray-600">Only premium silk, cotton, and natural dyes</p>
                            </div>
                        </div>
                       
                        <div class="flex items-start">
                            <div class="bg-yellow-100 p-2 rounded-full mr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Certificate of Authenticity</h4>
                                <p class="text-gray-600">Each piece comes with royal artisan signature</p>
                            </div>
                        </div>
                    </div>              
            </div>
        </div>
    </section>




  <!-- Newsletter -->
<section class="py-16 royal-gradient">
    <div class="container mx-auto px-4 text-center">
        <h2 class="playfair text-3xl font-bold text-white mb-4">Join the Royal Circle</h2>
        <p class="text-white mb-8 max-w-2xl mx-auto">Subscribe to receive exclusive access to royal collections, artisan stories, and invitations to our private showcases.</p>

        <form action="subscribe.php" method="POST" class="max-w-md mx-auto flex">
            <input 
                type="email" 
                name="email" 
                placeholder="Your email address" 
                required
                class="flex-grow px-4 py-3 rounded-l-lg focus:outline-none"
            >
            <button 
                type="submit" 
                class="bg-yellow-800 text-white px-6 py-3 rounded-r-lg font-bold hover:bg-yellow-900 transition duration-300">
                Subscribe
            </button>
        </form>

        <p class="text-white text-sm mt-4">We respect your privacy. Unsubscribe at any time.</p>
    </div>
</section>


<!-- Footer -->
    <footer class="bg-yellow-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="playfair text-xl font-bold mb-4">Address</h3>
                    <p class="mb-4">Kompleks Pengembangan Tenun Pahang Diraja Sultan Haji Ahmad Shah,
                        Kg.Soi, Jalan Kempadang Perdana 1,
                        25150 Kuantan, Pahang Darul Makmur.
                    </p>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/tenunpahangrasb/" target="_blank" class="text-white hover:text-yellow-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"></path>
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/tenun.pahang.diraja/" target="_blank" class="text-white hover:text-yellow-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path>
                            </svg>
                        </a>
                        
                    </div>
                </div>
               
                <div>
                    <h4 class="playfair text-lg font-bold mb-4">Collections</h4>
                    <ul class="space-y-2">
                        <li><a href="../Home/royalTenun.php" class="hover:text-yellow-300">Heritage Weaves</a></li>
                        <li><a href="../Home/CP.php" class="hover:text-yellow-300">Cultural Patterns</a></li>
                        
                    </ul>
                </div>
               
                <div>




<h4 class="playfair text-lg font-bold mb-4">About</h4>
                    <ul class="space-y-2">
                        <li><a href="../Home/about.php" class="hover:text-yellow-300">Vission</a></li>
                        <li><a href="../Home/about.php" class="hover:text-yellow-300">Mission</a></li>
                        <li><a href="../Home/about.php" class="hover:text-yellow-300">Contact</a></li>
                    </ul>
                </div>
               
                <div>
                    <h4 class="playfair text-lg font-bold mb-4">Customer Care</h4>
                    <ul class="space-y-2">
                        <li><a href="../Home/FAQ.php" class="hover:text-yellow-300">FAQ</a></li>
                        <li><a href="../Home/shipping.php" class="hover:text-yellow-300">Shipping</a></li>
                        <li><a href="../Home/returns.php" class="hover:text-yellow-300">Returns</a></li>
                        <li><a href="../Home/CI.php" class="hover:text-yellow-300">Care Instructions</a></li>
                        <li><a href="../Home/G.php" class="hover:text-yellow-300">Authenticity Guarantee</a></li>
                    </ul>
                </div>
            </div>
           
            <div class="border-t border-yellow-700 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-yellow-300 mb-4 md:mb-0">© 2025 TenunLoka. All rights reserved.</p>
                <div class="flex space-x-6">
                    <a href="../Home/p&p.php" class="text-yellow-300 hover:text-white">Privacy Policy</a>
                    <a href="../Home/tos.php" class="text-yellow-300 hover:text-white">Terms of Service</a>
                    
                </div>
            </div>
        </div>
    </footer>


    <!-- Mobile Menu -->
    <div id="mobileMenu" class="fixed inset-0 bg-yellow-800 z-50 hidden">
        <div class="absolute top-4 right-4">
            <button id="closeMenu" class="text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
       
        <div class="h-full flex flex-col items-center justify-center space-y-8">
            <a href="#" class="text-2xl text-white font-medium">Home</a>
            <a href="#" class="text-2xl text-white font-medium">Collections</a>
            <a href="#" class="text-2xl text-white font-medium">Royal Crafts</a>
            <a href="#" class="text-2xl text-white font-medium">About</a>
            <a href="#" class="text-2xl text-white font-medium">Contact</a>
        </div>
    </div>




<script>
        // Mobile menu toggle
        const mobileMenu = document.getElementById('mobileMenu');
        const menuToggle = document.querySelector('header button[class*="md:hidden"]');
        const closeMenu = document.getElementById('closeMenu');
       
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
        });
       
        closeMenu.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });
       
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
               
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
       
        // Product card interaction
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.querySelector('img').classList.add('shadow-lg');
            });
           
            card.addEventListener('mouseleave', () => {
                card.querySelector('img').classList.remove('shadow-lg');
            });
        });

       



    </script>
</body>
</html>
