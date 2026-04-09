<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamar Kos</title>
    @include('layouts.header')
    @vite('resources/css/app.css') 
    
</head>
<body class="bg-gray-100 min-h-screen">
    @include('layouts.sidebar')
    <!-- Main content -->
    <div class="p-4 mt-4 sm:ml-64 pt-10">
        <div class="flex flex-col mt-6">
            <div class="items-center justify-between lg:flex">
                <!-- Bagian atas: Pencarian dan Tombol Tambah -->
                <div class="w-full">
                    <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                        <!-- Form Pencarian -->
                        <div class="w-full md:w-1/2">
                        </div>
                        <!-- Tombol Tambah Kamar -->
                        <div>
                            <button data-modal-target="tambah-modal" data-modal-toggle="tambah-modal" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">
                                Tambah Tipe Kamar
                            </button>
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
                                    <div class="flex justify-between mt-4">
                                        <button data-modal-target="edit-modal-{{ $item->tipe_kamar }}" data-modal-toggle="edit-modal-{{ $item->tipe_kamar }}" class="py-2 px-3 flex items-center text-sm font-medium text-white bg-yellow-500 rounded-lg hover:bg-yellow-800">
                                            <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>
                                            Edit
                                        </button>
                                        <button data-modal-target="delete-modal-{{ $item->tipe_kamar }}" data-modal-toggle="delete-modal-{{ $item->tipe_kamar }}" class="flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 font-medium rounded-lg text-sm px-3 py-2">
                                            <svg class="h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="tambah-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full">
                                <div class="absolute inset-0 bg-black opacity-50"></div>
                                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                                        
                                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                            
                                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                                    Tambah Tipe Kamar
                                                </h3>
                                                <button type="button" data-modal-hide="tambah-modal" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                    </svg>
                                                    <span class="sr-only">Close modal</span>
                                                </button>
                                            </div>
                                            
                                            <div class="p-4 md:p-5 space-y-4">
                                                @if ($errors->any())
                                                    <div class="alert alert-danger">
                                                        <ul>
                                                            @foreach ($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                                <form action="{{ route('storeTipeKamar') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div>
                                                        <label for="tipe_kamar" class="block mb-2 text-sm font-medium text-gray-700">Nama Tipe Kamar</label>
                                                        <input type="text" id="tipe_kamar" name="tipe_kamar" 
                                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" >
                                                    </div> 
                                                    <div>
                                                        <label for="harga_sewa" class="block mb-2 text-sm font-medium text-gray-700">Harga Sewa</label>
                                                        <input type="text" name="harga_sewa" 
                                                        class="harga_sewa mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" >
                                                    </div> 
                                                    <div>
                                                        <label for="deskripsi" class="block mb-2 text-sm font-medium text-gray-700">Deskripsi</label>
                                                        <input type="text" id="deskripsi" name="deskripsi" class="mt-1 block w-full p-4 text-gray-900 border border-gray-300 rounded-lg text-base focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                    </div> 

                                                    
                                                    <div>
                                                        <label for="gambar" class="mt-1 block mb-2 text-sm font-medium text-gray-900 dark:text-white">Foto Kamar</label>
                                                        <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" 
                                                            aria-describedby="file_input_help" 
                                                            name="gambar[]" 
                                                            id="gambar" 
                                                            type="file" multiple="true">
                                                        <p class=" mb-2 text-sm text-gray-500 dark:text-gray-300">Bisa upload beberapa gambar. Format: PNG, JPG, atau JPEG. Maksimal ukuran 2MB per gambar.</p>
                                                    </div>

                                                
                                                    <div>
                                                        <button type="submit" 
                                                            class="w-full mb-2 mt-1 bg-blue-500 text-white py-3 px-4 rounded-md hover:bg-blue-600 focus:ring focus:ring-blue-300">
                                                            Simpan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="edit-modal-{{ $item->tipe_kamar}}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full">
                                    <div class="absolute inset-0 bg-black opacity-50"></div>
                                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Tipe Kamar</h3>
                                                <button type="button" data-modal-hide="edit-modal-{{ $item->tipe_kamar }}" class="close-modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                    </svg>
                                                    <span class="sr-only">Close modal</span>
                                                </button>
                                            </div>
                                            <div class="p-4 md:p-5 space-y-4">
                                                <form method="POST" action="{{ route('updateTipeKamar', ['id' => $item->id]) }}" id="updateForm" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="mb-4">
                                                        <label for="tipe_kamar" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tipe Kamar</label>
                                                        <input type="text" name="tipe_kamar" id="tipe_kamar" value="{{ $item->tipe_kamar}}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Type room name" required>
                                                    </div>
                                                    <!-- Wrapper Harga dan Status -->
                                                    <div class="grid grid-cols-2 gap-4 mb-4">
                                                        <!-- Harga -->
                                                        <div>
                                                            <label for="harga_sewa" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Harga</label>
                                                            <input type="text" name="harga_sewa" value="{{ $item->harga_sewa}}" class="harga_sewa w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Rp.xxx.xxx" required>
                                                        </div>   
                                                    </div>
                                                    <!-- Wrapper Deskripsi -->
                                                    <div class="mb-4">
                                                        <label for="deskripsi" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
                                                        <textarea id="deskripsi" name="deskripsi" rows="1" value="{{ $item->deskripsi}}" class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Write room description here" required></textarea>
                                                    </div>
                                                    <!-- Wrapper Foto Kamar -->
                                                    <div>
                                                        <label for="gambar" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Foto Kamar</label>
                                                        <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" 
                                                            aria-describedby="file_input_help" 
                                                            name="gambar[]" 
                                                            id="gambar" 
                                                            type="file" multiple="true">
                                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Bisa upload beberapa gambar. Format: PNG, JPG, atau JPEG. Maksimal ukuran 2MB per gambar.</p>
                                                    </div>
                                                    <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                                                        <button id="simpanButton" data-modal-hide="edit-modal" type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal Delete -->
                                <div id="delete-modal-{{ $item->tipe_kamar }}" tabindex="-1" class="hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full bg-gray-900 bg-opacity-50">
                                    <div class="relative p-4 w-full max-w-md">
                                        <div class="relative bg-white rounded-lg shadow-lg dark:bg-gray-800">
                                            <!-- Tombol Close -->
                                            <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="delete-modal-{{ $item->tipe_kamar }}">
                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                </svg>
                                                <span class="sr-only">Close modal</span>
                                            </button>
                                            <!-- Form Delete -->
                                            <form method="POST" action="{{ route('deleteKamar', ['id' => $item->id]) }}" id="updateForm" enctype="multipart/form-data">
                                                @csrf
                                                @method('DELETE')
                                                <div class="p-4 md:p-5 text-center">
                                                    <!-- Icon Warning -->
                                                    <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                                    </svg>
                                                    <!-- Text Konfirmasi -->
                                                    <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                                                        Apakah Anda Yakin Menghapus Kamar Ini?
                                                    </h3>
                                                    <!-- Tombol Konfirmasi -->
                                                    <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                                                        Ya, Saya Yakin
                                                    </button>
                                                    <!-- Tombol Batal -->
                                                    <button data-modal-hide="delete-modal-{{ $item->tipe_kamar }}" type="button" class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                        Tidak
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    document.querySelectorAll('.harga_sewa').forEach(function(hargaInput) {
        // Format saat input
        hargaInput.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value) {
                this.value = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(value);
            } else {
                this.value = '';
            }
        });

        // Format saat submit (hapus format, kirim angka saja)
        hargaInput.closest('form').addEventListener('submit', function () {
            hargaInput.value = hargaInput.value.replace(/\D/g, '');
        });
    });
</script>

</html>