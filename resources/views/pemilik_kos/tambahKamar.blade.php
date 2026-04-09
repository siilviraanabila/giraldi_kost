<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ketersediaan Kamar Kos</title>
    @include('layouts.header')
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">
    @include('layouts.sidebar')
    <div class="p-4 mt-2 sm:ml-64 pt-10">
        <div class="flex flex-col mt-6">
            <div class="min-h-screen p-6">
                <div class="max-w-7xl mx-auto">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex mb-2 items-center space-x-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-5 bg-green-500 rounded-full border border-gray-200"></div>
                                <span class="text-sm font-medium text-gray-600">Tersedia</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-5 bg-red-500 rounded-full border border-gray-200"></div>
                                <span class="text-sm font-medium text-gray-600">Tidak Tersedia</span>
                            </div>
                        </div>
                        <div class="flex mb-2">
                            <button data-modal-target="tambah-modal" data-modal-toggle="tambah-modal" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-4" type="button">
                                Tambah Kamar</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Looping Tipe Kamar -->
                        @foreach ($tipeKamars as $tipeKamar)
                            <div class="p-4 bg-gray-50 shadow-md rounded-lg">
                                <!-- Nama Tipe -->
                                <h2 class="mb-4 text-center text-lg font-semibold text-gray-700">
                                    {{ $tipeKamar->tipe_kamar }}
                                </h2>
                                
                                <!-- Daftar Kamar -->
                                <div class="grid grid-cols-3 gap-4">
                                    @forelse ($tipeKamar->kamars as $kamar)
                                    <div class="flex flex-col items-center">
                                        <!-- Nomor Kamar -->
                                        <div class="flex items-center justify-center w-16 h-16 text-white font-semibold rounded-lg shadow 
                                            @if($kamar->status === 'Tersedia') bg-green-500 @else bg-red-500 @endif">
                                            {{ $kamar->nomor_kamar }}
                                        </div>

                                        <!-- Toggle Switch -->
                                        <form action="{{ route('updateKamar', $kamar->nomor_kamar) }}" method="POST" class="mt-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $kamar->status === 'Tersedia' ? 'Tidak Tersedia' : 'Tersedia' }}">
                                            <button type="submit" class="relative w-12 h-7 bg-gray-300 rounded-full focus:outline-none focus:ring-4 focus:ring-blue-300 transition duration-300 ease-in-out">
                                                <!-- Lingkaran toggle -->
                                                <div class="absolute top-1 left-1 w-5 h-5 bg-white border-2 rounded-full shadow-md transition-all duration-300 ease-in-out transform
                                                    @if($kamar->status === 'Tersedia') translate-x-5 bg-green-500 @else translate-x-0 bg-red-500 @endif">
                                                </div>
                                            </button>
                                        </form>

                                    </div>
                                    @empty
                                        <div class="col-span-3 text-center text-gray-500">
                                            Tidak ada kamar tersedia
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>

                
                        <div id="tambah-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full">
                            <div class="absolute inset-0 bg-black opacity-50"></div>
                                <div class="relative p-4 w-full max-w-2xl max-h-full">
                                    <!-- Modal content -->
                                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                        <!-- Modal header -->
                                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                                Tambah Kamar
                                            </h3>
                                            <button type="button" data-modal-hide="tambah-modal" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                </svg>
                                                <span class="sr-only">Close modal</span>
                                            </button>
                                        </div>
                                        <!-- Modal body -->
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
                                            <form action="{{ route('storeTambahKamar')}}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div>
                                                    <label for="tipe_kamar" class="block mb-2 text-sm font-medium text-gray-700">Tipe Kamar</label>
                                                    <select id="tipe_kamar" name="tipe_kamar" 
                                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                        <option selected="">--Pilih Tipe Kamar--</option>
                                                        @foreach($tipeKamars as $tipeKamar)
                                                        <option value="{{ $tipeKamar->id }}">{{ $tipeKamar->tipe_kamar }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label for="nomor_kamar" class="block mb-3 mt-3  text-sm font-medium text-gray-700">Nomor Kamar</label>
                                                    <input type="number" id="nomor_kamar" name="nomor_kamar" 
                                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" >
                                                </div> 
                                
                                                <!-- Submit Button -->
                                                <div>
                                                    <button type="submit" 
                                                    class="w-full mb-3 mt-5 submit-button text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600">
                                                        Simpan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
