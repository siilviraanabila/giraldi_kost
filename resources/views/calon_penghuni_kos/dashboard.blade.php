<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Calon Penghuni Kos</title>
    @include('layouts.header')
    @vite('resources/css/app.css') 
    
</head>
<body class="bg-gray-100 min-h-screen">
    @include('layouts.sidebar')
    <!-- Main content -->
    <div class="p-4 sm:ml-64 pt-16">
        <div class="items-center justify-between lg:flex">
            <!-- Bagian atas: Pencarian dan Tombol Tambah -->
            <div class="w-full">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                    <!-- Form Pencarian -->
                    <div class="w-full md:w-1/2">
                        <!-- <form class="flex items-center" method="GET" action="{{ route('search') }}">
                            <label for="default-search" class="sr-only">Search</label>
                            <div class="relative w-full">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="search" name="search" id="default-search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Search" required>
                            </div>
                        </form> -->
                    </div>
                    <div>
                        <a href="{{ route('pemesananKamar') }}" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Booking Now
                        </a>
                    </div>
                </div>
                <!-- Grid Kamar -->
                <div class="container mx-auto max-w-screen-xl px-4 py-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach ($tipeKamar as $item)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden w-full">
                            <!-- Carousel -->
                            <div id="carousel-{{ $item->id }}" class="relative" data-carousel="slide">
                                <div class="relative h-56 overflow-hidden rounded-lg md:h-64">
                                    @foreach($item->fotos as $foto)
                                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                        <img src="{{ asset('foto_kamar/' . $foto->file_name) }}" class="absolute block w-full h-full object-cover" alt="Gambar Kamar">
                                    </div>
                                    @endforeach
                                </div>
                                <!-- Indikator Carousel -->
                                <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3">
                                    @foreach($item->fotos as $index => $foto)
                                    <button type="button" class="w-3 h-3 rounded-full bg-white/30 hover:bg-white/50" data-carousel-slide-to="{{ $index }}"></button>
                                    @endforeach
                                </div>
                                <!-- Kontrol Carousel -->
                                <button type="button" class="absolute top-0 left-0 z-30 flex items-center justify-center h-full px-4 group focus:outline-none" data-carousel-prev>
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                                        </svg>
                                    </span>
                                </button>
                                <button type="button" class="absolute top-0 right-0 z-30 flex items-center justify-center h-full px-4 group focus:outline-none" data-carousel-next>
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                            <!-- Detail Kamar -->
                            <div class="p-4">
                                <div class="flex justify-between items-center">
                                    <h3 class="text-lg font-bold">{{ $item->tipe_kamar }}</h3>
                                    <!-- <span class="text-red-500 text-sm">{{ $item->jumlah }} kamar tersedia</span> -->
                                </div>
                                <p class="text-sm text-gray-600">{{ $item->deskripsi }}</p>
                                <p class="mt-2 text-blue-600 font-semibold">Rp. {{ number_format($item->harga_sewa, 0, ',', '.') }}</p>
                                
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Flowbite Script -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
</body>
</html>
