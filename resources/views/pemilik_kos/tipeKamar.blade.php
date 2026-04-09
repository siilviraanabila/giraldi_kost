<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tipe Kamar</title>
    @include('layouts.header')
    @vite('resources/css/app.css') 
<body>
    <div class="bg-gray-100 min-h-screen">
        @include('layouts.sidebar')
        <div class="p-2 mt-2 sm:ml-64 pt-10">
            <div class="flex flex-col mt-6">
                <div class="container max-w-full mx-auto bg-white p-4 rounded-lg shadow-md">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('storeTipeKamar') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label for="tipe_kamar" class="block text-sm font-medium text-gray-700">Nama Tipe Kamar</label>
                            <input type="text" id="tipe_kamar" name="tipe_kamar" 
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" >
                        </div> 
                        <div>
                            <label for="harga_sewa" class="block text-sm font-medium text-gray-700">Harga Sewa</label>
                            <input type="number" id="harga_sewa" name="harga_sewa" 
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" >
                        </div> 
                        <div>
                            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <input type="text" id="deskripsi" name="deskripsi" class="mt-1 block w-full p-4 text-gray-900 border border-gray-300 rounded-lg text-base focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        </div> 
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select id="status" name="status" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option selected="">--Pilih Status--</option>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Tidak Tersedia">Tidak Tersedia</option>
                            </select>
                        </div>

                        <!-- Bukti Upload -->
                        <div>
                            <label for="gambar" class="mt-1 block mb-2 text-sm font-medium text-gray-900 dark:text-white">Foto Kamar</label>
                            <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" 
                                aria-describedby="file_input_help" 
                                name="gambar[]" 
                                id="gambar" 
                                type="file" multiple="true">
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Bisa upload beberapa gambar. Format: PNG, JPG, atau JPEG. Maksimal ukuran 2MB per gambar.</p>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit" 
                                class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600 focus:ring focus:ring-blue-300">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
    
</head>