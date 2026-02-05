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
      margin: 0;
    }

    .playfair { font-family: 'Playfair Display', serif; }
    .royal-gradient { background: linear-gradient(135deg, var(--royal-yellow) 0%, var(--dark-yellow) 100%); }
    .nav-item:hover { border-bottom: 3px solid var(--rich-brown); }
    .cart-badge { box-shadow: 0 0 0 2px white; }

    /* Gallery */
    .container { max-width: 800px; margin: 0 auto; position: relative; }
    .mySlides { display: none; text-align: center; }
    .mySlides img { max-height: 400px; margin: 0 auto; border-radius: 8px; }
    .mySlides p { margin-top: 8px; font-size: 14px; color: #3A2D1C; }

    .prev, .next {
      cursor: pointer;
      position: absolute;
      top: 40%;
      width: auto;
      padding: 16px;
      color: white;
      font-weight: bold;
      font-size: 20px;
      user-select: none;
      background: rgba(0, 0, 0, 0.5);
      border-radius: 50%;
    }

    .next { right: 0; }
    .prev:hover, .next:hover { background-color: rgba(0,0,0,0.8); }

    .caption-container {
      text-align: center;
      background-color: #222;
      padding: 6px;
      color: white;
      border-radius: 4px;
      margin-top: 6px;
    }

    .row { display: flex; justify-content: center; margin-top: 10px; }
    .column { flex: 0 0 60px; margin: 0 4px; }
    .column img { width: 100%; border-radius: 4px; cursor: pointer; opacity: 0.6; }
    .column img.active, .column img:hover { opacity: 1; }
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
          <!-- Search -->
          <form action="action_page.php" method="GET" class="relative">
            <input type="text" name="search" placeholder="Search..."
              class="pl-3 pr-10 py-1 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 text-sm">
            <button type="submit"
              class="absolute right-1 top-1/2 transform -translate-y-1/2 p-1.5 rounded-full bg-yellow-500 hover:bg-yellow-600 text-white text-sm">
              <i class="fa fa-search"></i>
            </button>
          </form>

        <!-- Cart Icon -->
<a href="../Cart/homapge_cart.php" class="relative p-2 rounded-full hover:bg-yellow-600" title="View Cart">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
    </svg>

          <!-- Login -->
          <a href="../ManageLogin/login.php" class="p-2 rounded-full hover:bg-yellow-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Gallery -->
  <h2 class="text-center text-2xl font-bold mt-6">Gallery</h2>

  <div class="container mt-6">
    <!-- Slides -->
    <div class="mySlides">
      <img src="/TenunLoka/gambar1.jpg" alt="Visitor 1">
      <p>📌 PKNP Tenun Pahang welcomed officers from the Alumni Development Centre of Universiti Sains Malaysia (USM).</p>
    </div>

    <div class="mySlides">
      <img src="/TenunLoka/gambar2.jpg" alt="Visitor 2">
      <p>📌 PKNP Tenun Pahang welcomed FELDA Kumai visitors for a learning visit.</p>
    </div>

    <div class="mySlides">
      <img src="/TenunLoka/gambar3.jpg" alt="Visitor 3">
      <p>📌 PKNP Tenun Pahang received a visit from the Masters of Malaysia Cuisine. </p>
    </div>

    <div class="mySlides">
      <img src="/TenunLoka/gambar4.jpg" alt="Visitor 4">
      <p>📌 PKNP Tenun Pahang participated in the Malaysia Open House Exhibition @ ASEAN 2025.</p>
    </div>

    <div class="mySlides">
      <img src="/TenunLoka/gambar5.jpg" alt="Visitor 5">
      <p>📌 PKNP Tenun Pahang welcomed visitors from the Public Service Department (JPA).</p>
    </div>
    

    <!-- Navigation -->
    <a class="prev" onclick="plusSlides(-1)">❮</a>
    <a class="next" onclick="plusSlides(1)">❯</a>

   

    <!-- Thumbnails -->
    <div class="row">
      <div class="column"><img class="demo cursor" src="/TenunLoka/gambar1.jpg" onclick="currentSlide(1)" alt="Visitor 1"></div>
      <div class="column"><img class="demo cursor" src="/TenunLoka/gambar2.jpg" onclick="currentSlide(2)" alt="Visitor 2"></div>
      <div class="column"><img class="demo cursor" src="/TenunLoka/gambar3.jpg" onclick="currentSlide(3)" alt="Visitor 3"></div>
      <div class="column"><img class="demo cursor" src="/TenunLoka/gambar4.jpg" onclick="currentSlide(3)" alt="Visitor 3"></div>
      <div class="column"><img class="demo cursor" src="/TenunLoka/gambar5.jpg" onclick="currentSlide(3)" alt="Visitor 3"></div>
    </div>
  </div>

     <footer class="bg-[#F5D042] text-rich-brown py-6 mt-10">
        <div class="container mx-auto text-center text-sm">
            &copy; 2025 TenunLoka. All rights reserved.
        </div>
    </footer>

  <script>
    let slideIndex = 0;
    autoSlides();

    function plusSlides(n) {
      slideIndex += n - 1;
      autoSlides();
    }

    function currentSlide(n) {
      slideIndex = n - 1;
      autoSlides();
    }

    function autoSlides() {
      let i;
      let slides = document.getElementsByClassName("mySlides");
      let dots = document.getElementsByClassName("demo");
      let captionText = document.getElementById("caption");

      for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
      }
      slideIndex++;
      if (slideIndex > slides.length) { slideIndex = 1 }

      for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
      }

      slides[slideIndex - 1].style.display = "block";
      dots[slideIndex - 1].className += " active";
      

      setTimeout(autoSlides, 4000); // Change every 4s
    }
  </script>
</body>
</html>
