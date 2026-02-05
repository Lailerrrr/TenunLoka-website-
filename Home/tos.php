<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TenunLoka - Terms of Service</title>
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

        .terms-item {
            background-color: white;
            border-radius: 12px;
            padding: 24px;
            margin: 16px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 4px solid var(--royal-yellow);
        }

        .terms-item:hover {
            transform: translateX(8px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .terms-question {
            font-weight: 600;
            font-size: 18px;
            color: var(--rich-brown);
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .terms-question::after {
            content: '+';
            font-size: 24px;
            margin-left: auto;
            transition: transform 0.3s ease;
        }

        .terms-item.active .terms-question::after {
            content: '−';
            transform: rotate(0deg);
        }

        .terms-answer {
            display: none;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            color: #4a5568;
            line-height: 1.6;
        }

        .terms-item.active .terms-answer {
            display: block;
        }

        .highlight {
            background: linear-gradient(120deg, var(--light-yellow) 0%, transparent 100%);
            padding: 2px 6px;
            border-radius: 4px;
        }
       
        .royal-gradient {
            background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%);
        }
       
        .nav-item:hover {
            border-bottom: 3px solid var(--rich-brown);
        }

        .footer {
            background: var(--royal-yellow);
            color: var(--rich-brown);
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
       
        .cart-badge {
            box-shadow: 0 0 0 2px white;
        }

        .legal-notice {
            background: var(--light-yellow);
            padding: 20px;
            border-radius: 12px;
            margin: 30px 0;
            text-align: center;
            border: 2px dashed var(--dark-yellow);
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
    <main class="container mx-auto px-4 py-10 max-w-4xl">
        <h1 class="text-4xl font-bold text-center mb-8 playfair text-rich-brown">Terms of Service</h1>
        
        <div class="legal-notice">
            <p class="text-lg font-semibold mb-2">📜 Important Legal Notice</p>
            <p class="text-sm">By accessing or using TenunLoka's services, you agree to be bound by these Terms of Service. Please read them carefully.</p>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">1. Acceptance of Terms</div>
            <div class="terms-answer">
                <p>By accessing or using the TenunLoka website, mobile application, or any services provided by TenunLoka ("Services"), you agree to be bound by these Terms of Service and our Privacy Policy. If you do not agree to these terms, please do not use our Services.</p>
                <p class="mt-3 text-sm text-gray-600">Last updated: January 2024</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">2. Account Registration</div>
            <div class="terms-answer">
                <p>To access certain features of our Services, you may be required to create an account. You must provide accurate and complete information and keep your account information updated.</p>
                <ul class="list-disc list-inside mt-3 space-y-2 text-sm">
                    <li>You are responsible for maintaining the confidentiality of your account credentials</li>
                    <li>You are responsible for all activities that occur under your account</li>
                    <li>You must be at least 18 years old to create an account</li>
                    <li>We reserve the right to suspend or terminate accounts that violate these terms</li>
                </ul>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">3. Products and Pricing</div>
            <div class="terms-answer">
                <p>TenunLoka offers authentic royal weaving products through our platform. All products are subject to availability and prices are subject to change without notice.</p>
                <p class="mt-3"><span class="highlight">Pricing Information:</span> We strive to display accurate prices and product information. However, errors may occur. We reserve the right to correct any errors and to cancel orders arising from such errors.</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">4. Orders and Payment</div>
            <div class="terms-answer">
                <p>All orders are subject to acceptance and availability. Payment must be received in full before orders are processed and shipped.</p>
                <p class="mt-3"><span class="highlight">Accepted Payment Methods:</span> Credit/Debit Cards, Bank Transfer, E-wallets, and other payment methods as specified on our platform.</p>
                <p class="mt-3 text-sm text-gray-600">Currency: All transactions are processed in Malaysian Ringgit (MYR)</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">5. Shipping and Delivery</div>
            <div class="terms-answer">
                <p>We aim to process and ship orders within 3-5 business days. Delivery times vary based on your location and the shipping method selected.</p>
                <p class="mt-3"><span class="highlight">International Shipping:</span> Available to select countries. Additional customs fees and import duties may apply and are the responsibility of the customer.</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">6. Returns and Refunds</div>
            <div class="terms-answer">
                <p>We offer a 14-day return policy for unused products in their original condition. Some products may have specific return conditions due to their handmade nature.</p>
                <p class="mt-3"><span class="highlight">Refund Process:</span> Refunds are processed within 7-10 business days after we receive and inspect the returned item.</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">7. Intellectual Property</div>
            <div class="terms-answer">
                <p>All content on the TenunLoka platform, including text, graphics, logos, and images, is the property of TenunLoka or its content suppliers and is protected by intellectual property laws.</p>
                <p class="mt-3"><span class="highlight">Traditional Patterns:</span> The weaving patterns and designs featured are part of cultural heritage and may have additional protections under traditional knowledge laws.</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">8. User Conduct</div>
            <div class="terms-answer">
                <p>You agree not to use the Services for any unlawful purpose or in any way that might harm, damage, or disparage TenunLoka or its reputation.</p>
                <p class="mt-3">Prohibited activities include but are not limited to:</p>
                <ul class="list-disc list-inside mt-2 text-sm space-y-1">
                    <li>Unauthorized commercial activities</li>
                    <li>Infringing on intellectual property rights</li>
                    <li>Posting false or misleading information</li>
                    <li>Attempting to interfere with service functionality</li>
                </ul>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">9. Limitation of Liability</div>
            <div class="terms-answer">
                <p>TenunLoka shall not be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of or inability to use the Services.</p>
                <p class="mt-3">Our total liability for any claims under these terms shall not exceed the amount you paid to TenunLoka for the Services in the six months prior to the claim.</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">10. Governing Law</div>
            <div class="terms-answer">
                <p>These Terms of Service shall be governed by and construed in accordance with the laws of Malaysia, without regard to its conflict of law provisions.</p>
                <p class="mt-3">Any disputes arising from these terms shall be subject to the exclusive jurisdiction of the courts located in Malaysia.</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">11. Changes to Terms</div>
            <div class="terms-answer">
                <p>We reserve the right to modify these Terms of Service at any time. We will notify users of significant changes through email or by posting a notice on our website.</p>
                <p class="mt-3">Continued use of the Services after changes constitutes acceptance of the modified terms.</p>
            </div>
        </div>

        <div class="terms-item" onclick="toggleTerms(this)">
            <div class="terms-question">12. Contact Information</div>
            <div class="terms-answer">
                <p>For questions about these Terms of Service, please contact us:</p>
                <p class="mt-3"><strong>Email:</strong> support@gmail.com</p>
                <p><strong>Address:</strong> Pusat Tenunan Diraja Pahang, Malaysia</p>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 mt-8 text-center border-2 border-dashed border-yellow-400">
            <p class="text-sm text-gray-600">By using TenunLoka's services, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.</p>
        </div>
    </main>

   <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10">
        <div class="container mx-auto text-center text-sm">
            &copy; 2025 TenunLoka. All rights reserved.
        </div>
    </footer>


    <script>
        function toggleTerms(element) {
            // Close all other open terms items
            const allItems = document.querySelectorAll('.terms-item');
            allItems.forEach(item => {
                if (item !== element && item.classList.contains('active')) {
                    item.classList.remove('active');
                }
            });
            
            // Toggle the clicked item
            element.classList.toggle('active');
        }

        // Optional: Open the first term by default
        document.addEventListener('DOMContentLoaded', function() {
            const firstTerm = document.querySelector('.terms-item');
            if (firstTerm) {
                firstTerm.classList.add('active');
            }
        });
    </script>
</body>
</html>
