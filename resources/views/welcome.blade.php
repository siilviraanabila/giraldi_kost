<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Giraldi Kost</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>

</head>
<body class="bg-gray-100 font-sans leading-relaxed">

  <!-- Header -->
  <header class="bg-white shadow-md">
    <div class="container mx-auto flex justify-between items-center p-4">
      <div class="flex items-center space-x-4">
        <img src="/logo2.png" alt="Giraldi Kost Logo" class="h-10 w-auto" />
      </div>
      <nav class="flex items-center space-x-6">
        <ul class="hidden md:flex space-x-4">
            <!-- <li><a href="#" class="text-gray-700 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600 transition duration-200 pb-1">Home</a></li> -->
            <li><a href="#about" class="text-gray-700 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600 transition duration-200 pb-1">Tentang Kami</a></li>
            <li><a href="#gallery" class="text-gray-700 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600 transition duration-200 pb-1">Galeri</a></li>
        </ul>

        <!-- Tombol Login & Register -->
        <div class="flex space-x-2">
            <a href="{{ route('login') }}">
                <button type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 focus:outline-none dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Login
                </button>
            </a>
            <a href="{{ route('register') }}">
                <button type="button" class="text-blue-700 border border-blue-700 hover:bg-blue-700 hover:text-white focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mb-2 focus:outline-none dark:border-blue-500 dark:text-blue-500 dark:hover:bg-blue-500 dark:hover:text-white dark:focus:ring-blue-800">
                Register
                </button>
            </a>
        </div>

        </nav>

    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero bg-cover bg-center h-[400px] bg-[url('/depan.jpg')]">
    <div class="flex items-center justify-center h-full bg-black bg-opacity-60">
      <div class="text-center text-white px-4">
        <h2 class="text-4xl font-bold mb-2">Enjoy The Experience</h2>
        <p class="text-xl mb-4">Welcome To Kost Giraldi</p>
        
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="py-16 bg-white">
    <div class="container mx-auto px-4 text-center max-w-3xl">
      <h2 class="text-3xl font-bold mb-6 text-gray-800">Tentang Kami</h2>
      <p class="text-gray-700 text-lg leading-relaxed">
        Kost Giraldi adalah tempat tinggal yang nyaman dan aman di pusat kota Semarang. Kami menyediakan kamar-kamar yang bersih, fasilitas lengkap, dan suasana yang ramah seperti di rumah sendiri. Cocok untuk mahasiswa, pekerja, atau siapa pun yang mencari kenyamanan dengan harga terjangkau.
      </p>
    </div>
  </section>

  <!-- Gallery Section -->
  <section id="gallery" class="py-16 bg-gray-100">
  <div class="container mx-auto px-4">
    <h2 class="text-3xl font-bold mb-10 text-center text-gray-800">Galeri</h2>
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow-md overflow-hidden w-full">
          <div id="default-carousel" class="relative w-full" data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
              <!-- Carousel items -->
              <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                <img src="/gallery/gallery8.jpeg" class="absolute block w-full h-full object-cover" alt="Gallery 1">
              </div>
              <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="/gallery/gallery12.jpeg" class="absolute block w-full h-full object-cover" alt="Gallery 2">
              </div>
              <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="/gallery/gallery13.jpeg" class="absolute block w-full h-full object-cover" alt="Gallery 3">
              </div>
            </div>
            

            <!-- Slider indicators -->
            <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
              <bn type="button" class="w-3 h-3 rounded-full bg-white" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></bn>
              <button type="button" class="w-3 h-3 rounded-full bg-white" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
              <button type="button" class="w-3 h-3 rounded-full bg-white" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
            </div>

            <!-- Slider controls -->
            <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
              <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 6 10">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                </svg>
              </span>
            </button>
            <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
              <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 6 10">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
              </span>
            </button>
            <div class="p-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-bold">A</h3>
                    <span class="text-red-500 text-sm">2 kamar tersedia</span>
                </div>
                <p class="text-sm text-gray-600">Kamar mandi dalam AC dan TV</p>
                <p class="mt-2 text-blue-600 font-semibold">Rp. 1.500.000</p>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-md overflow-hidden w-full">
          <div id="default-carousel" class="relative w-full" data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
              <!-- Carousel items -->
              <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                <img src="/gallery/gallery7.jpeg" class="absolute block w-full h-full object-cover" alt="Gallery 1">
              </div>
              <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="/gallery/gallery14.jpeg" class="absolute block w-full h-full object-cover" alt="Gallery 2">
              </div>
              
            </div>
            

            <!-- Slider indicators -->
            <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
              <bn type="button" class="w-3 h-3 rounded-full bg-white" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></bn>
              <button type="button" class="w-3 h-3 rounded-full bg-white" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
              <button type="button" class="w-3 h-3 rounded-full bg-white" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
            </div>

            <!-- Slider controls -->
            <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
              <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 6 10">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                </svg>
              </span>
            </button>
            <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
              <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 6 10">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
              </span>
            </button>
            <div class="p-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-bold">B</h3>
                    <span class="text-red-500 text-sm">6 kamar tersedia</span>
                </div>
                <p class="text-sm text-gray-600">Kamar mandi dalam tanpa AC</p>
                <p class="mt-2 text-blue-600 font-semibold">Rp. 750.000</p>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-md overflow-hidden w-full">
          <div id="default-carousel" class="relative w-full" data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
              <!-- Carousel items -->
              <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                <img src="/gallery/gallery10.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 1">
              </div>
              <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="/gallery/gallery11.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 2">
              </div>
              <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="/gallery/gallery15.jpeg" class="absolute block w-full h-full object-cover" alt="Gallery 2">
              </div>
              
            </div>
            

            <!-- Slider indicators -->
            <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
              <bn type="button" class="w-3 h-3 rounded-full bg-white" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></bn>
              <button type="button" class="w-3 h-3 rounded-full bg-white" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
              <button type="button" class="w-3 h-3 rounded-full bg-white" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
            </div>

            <!-- Slider controls -->
            <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
              <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 6 10">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                </svg>
              </span>
            </button>
            <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
              <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 6 10">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
              </span>
            </button>
            <div class="p-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-bold">C</h3>
                    <span class="text-red-500 text-sm">7 kamar tersedia</span>
                </div>
                <p class="text-sm text-gray-600">Kamar mandi luar non ac</p>
                <p class="mt-2 text-blue-600 font-semibold">Rp. 600.000</p>
            </div>
          </div>
        </div>
    </div>
    <!--- Gallery lainnya -->
    <div class="grid gap-4 mt-10">
      <div class="bg-white rounded-lg shadow-md overflow-hidden w-full">
        <div id="default-carousel" class="relative w-full" data-carousel="slide">
          <!-- Carousel wrapper -->
          <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
            <!-- Carousel items -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
              <img src="/gallery/gallery2.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 1">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
              <img src="/gallery/gallery1.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 2">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
              <img src="/gallery/gallery5.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 3">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
              <img src="/gallery/gallery6.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 3">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
              <img src="/gallery/gallery4.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 3">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
              <img src="/gallery/gallery3.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 3">
            </div>
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
              <img src="/gallery/gallery9.jpg" class="absolute block w-full h-full object-cover" alt="Gallery 3">
            </div>
          </div>
          

          <!-- Slider indicators -->
          <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
            <bn type="button" class="w-3 h-3 rounded-full bg-white" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></bn>
            <button type="button" class="w-3 h-3 rounded-full bg-white" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
            <button type="button" class="w-3 h-3 rounded-full bg-white" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
          </div>

          <!-- Slider controls -->
          <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50">
              <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
              </svg>
            </span>
          </button>
          <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50">
              <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
              </svg>
            </span>
          </button>
          
        </div>
      </div>
  </div>
  
</section>



  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-8">
    <div class="container mx-auto text-center">
      <p class="mb-3">Phone: (081) 325-100-991 | Address: Jl. Puspowarno XII / 13, Semarang, Central Java</p>
      <div class="flex justify-center space-x-6 mb-4">
        <a href="#" class="hover:text-blue-400">Facebook</a>
        <a href="#" class="hover:text-blue-400">Instagram</a>
      </div>
      <p class="text-sm">© 2025 Kost Giraldi. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>
