<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran</title>
    @include('layouts.header')
    @vite('resources/css/app.css') 
</head>
<body class="bg-gray-100 min-h-screen">
    @include('layouts.sidebar')
    <div class="p-4 sm:ml-64 pt-16">
        <div class="items-center justify-between lg:flex">
            <div class="p-2 w-full">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                    <div class="w-full md:w-1/2">
                        <!-- <form class="flex items-center" method="GET" action="#">
                            <label for="search" class="sr-only">Search</label>
                            <div class="relative w-full">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="search" name="search" id="search"class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Search" required="">
                            </div>
                        </form> -->
                    </div>
                    <div class="flex items-center space-x-4">
                        <button type="button" data-modal-target="tambah-modal" data-modal-toggle="tambah-modal" class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">
                            Tambah Pengeluaran
                        </button>
                        <a href="{{ route('unduhPengeluaran')}}" class="rounded-lg w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Download PDF
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden shadow sm:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                                <thead class="bg-gray-300 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">No</th>
                                        <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Tanggal</th>
                                        <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Jumlah Pengeluaran</th>
                                        <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Kategori</th>
                                        <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Bukti Pembayaran</th>
                                        <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800">
                                    <tr>
                                    @foreach ($pengeluaran as $index => $item)
                                        <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">{{ $index + 1 }}</td>
                                        <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400"> {{ $item->tanggal }}</td>
                                        <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">Rp. {{ number_format($item->jumlah, 0, ',', '.') }}</td> 
                                        <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">
                                            {{ $item->kategori->nama ?? 'Tidak Ada Kategori' }}
                                        </td>

                                        <td class="p-4 text-sm font-semibold text-gray-500 dark:text-white">
                                            @if ($item->bukti_pembayaran)
                                                <!-- Tombol untuk membuka modal -->
                                                <button 
                                                    data-modal-target="buktiModal-{{ $item->id }}" 
                                                    data-modal-toggle="buktiModal-{{ $item->id }}"
                                                    class="text-blue-500 hover:underline"
                                                >
                                                    Lihat Bukti
                                                </button>

                                                <!-- Modal Flowbite -->
                                                <div id="buktiModal-{{ $item->id }}" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 flex justify-center items-center bg-black bg-opacity-50">
                                                    <div class="relative bg-white rounded-lg shadow-lg max-w-lg w-full">
                                                        <!-- Header Modal -->
                                                        <div class="flex justify-between items-center p-4 border-b">
                                                            <h3 class="text-lg font-semibold text-gray-900">Bukti Pembayaran</h3>
                                                            <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="buktiModal-{{ $item->id }}">
                                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                                </svg>
                                                                <span class="sr-only">Close modal</span>
                                                            </button>
                                                        </div>

                                                        <!-- Body Modal (Menampilkan Gambar) -->
                                                        
                                                        <div class="overflow-auto max-h-[80vh]">
                                                            <img src="{{ asset('bukti_pembayaran/' . $item->bukti_pembayaran) }}" alt="Bukti Pembayaran"
                                                                class="mx-auto max-h-[70vh] object-contain rounded-lg shadow-md">
                                                        </div>

                                                        <!-- Footer Modal -->
                                                        <div class="flex justify-end p-4 border-t">
                                                            <button 
                                                                class="bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded"
                                                                data-modal-hide="buktiModal-{{ $item->transaksi_id }}"
                                                            >
                                                                Tutup
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-red-500">Belum ada bukti</span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">
                                            <div class="flex items-center space-x-4">
                                                <button type="button" data-modal-target="edit-modal-{{ $item->id }}" data-modal-toggle="edit-modal-{{ $item->id }}"  class="py-2 px-3 flex items-center text-sm font-medium text-white bg-blue-700 rounded-lg border border-gray-500 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 -ml-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                                    </svg>
                                                    Edit
                                                </button>

                                                <button type="button" data-modal-target="delete-modal-{{ $item->id }}" data-modal-toggle="delete-modal-{{ $item->id }}" class="flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5" viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                    </svg>
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                            <div id="tambah-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full">
                                <div class="absolute inset-0 bg-black opacity-50" data-modal-hide="tambah-modal"></div>
                                <div class="relative p-4 w-full max-w-2xl max-h-full">
                                    <!-- Modal content -->
                                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                        <!-- Modal header -->
                                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                                Tambah Pengeluaran
                                            </h3>
                                            <button type="button" data-modal-hide="tambah-modal"  class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="default-modal">
                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                </svg>
                                                <span class="sr-only">Close modal</span>
                                            </button>
                                        </div>
                                        <!-- Modal body -->
                                        <div class="p-4 md:p-5 space-y-4">
                                            <form action="{{ route('storePengeluaran')}}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div class="mb-3">
                                                        <label for="tanggal" class="block mb-2 text-m font-medium text-gray-900 dark:text-white">Tanggal </label>
                                                        <input type="date" id="tanggal" name="tanggal" class="name-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700" required>
                                                        <p class="mt-2 text-xs text-red-600 dark:text-red-500">@error('tanggal') {{ $message }} @enderror</p>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="jumlah" class="block mb-2 text-m font-medium text-gray-900 dark:text-white">Jumlah Pengeluaran</label>
                                                        <input type="text" id="jumlah" name="jumlah" class="jumlah bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700" required>
                                                        <p class="mt-2 text-xs text-red-600 dark:text-red-500">@error('jumlah') {{ $message }} @enderror</p>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div class="mb-3">
                                                        <label for="kategori_id" class="block mb-2 text-m font-medium text-gray-900 dark:text-white">
                                                            Kategori
                                                        </label>
                                                        <div class="mt-1 rounded-md shadow-sm">
                                                            <select id="kategori_id" name="kategori_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700">
                                                                <option value="">-- Pilih Kategori Pengeluaran --</option>
                                                                @foreach ($kategoriKeuangan as $kategori)
                                                                    <option value="{{ $kategori->kategori_id }}">{{ $kategori->nama }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <p class="mt-2 text-xs text-red-600 dark:text-red-500">@error('kategori_id') {{ $message }} @enderror</p>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="metode_pembayaran" class="block mb-2 text-m font-medium text-gray-900 dark:text-white">
                                                            Metode Pembayaran
                                                        </label>
                                                        <select id="metode_pembayaran" name="metode_pembayaran" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700">
                                                            <option value="">-- Pilih Metode Pembayaran --</option>
                                                            <option value="Transfer">Transfer</option>
                                                            <option value="Cash">Cash</option>
                                                            
                                                        </select>
                                                        <p class="mt-2 text-xs text-red-600 dark:text-red-500">@error('metode_pembayaran') {{ $message }} @enderror</p>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="bukti_pembayaran" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bukti Pembayaran</label>
                                                        <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" 
                                                            aria-describedby="file_input_help" 
                                                            name="bukti_pembayaran" 
                                                            id="bukti_pembayaran" 
                                                            type="file">
                                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Format: PNG, JPG, atau JPEG. Maksimal ukuran 2MB per gambar.</p>
                                                        <p class="mt-2 text-xs text-red-600 dark:text-red-500">@error('bukti_pembayaran') {{ $message }} @enderror</p>
                                                </div>
                                                <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                                                    <button type="submit" class="submit-button text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="edit-modal-{{ $item->id}}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full">
                                <div class="absolute inset-0 bg-black opacity-50"></div>
                                <div class="relative p-4 w-full max-w-2xl max-h-full">
                                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Pengeluaran</h3>
                                            <button type="button" data-modal-hide="edit-modal-{{ $item->id }}" class="close-modal text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                </svg>
                                                <span class="sr-only">Close modal</span>
                                            </button>
                                        </div>
                                        <div class="p-4 md:p-5 space-y-4">
                                            <form method="POST" action="{{ route('updatePengeluaran', ['id' => $item->id]) }}" id="updateForm" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                
                                                <!-- Wrapper Harga dan Status -->
                                                <div class="grid grid-cols-2 gap-4 mb-2">
                                                    <!-- Harga -->
                                                    <div>
                                                        <label for="tanggal" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal</label>
                                                        <input type="date" name="tanggal" id="tanggal" value="{{ $item->tanggal}}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Rp.xxx.xxx" required>
                                                    </div>   
                                                
                                                    <!-- Wrapper Deskripsi -->
                                                    <div class="mb-2">
                                                        <label for="jumlah" class="block mb-2 text-m font-medium text-gray-900 dark:text-white">Jumlah Pengeluaran</label>
                                                        <input type="text" id="jumlah" name="jumlah" value="{{ $item->jumlah}}" class="jumlah bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700" required>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-2 gap-4 mb-2">
                                                    <!-- Harga -->
                                                    <div>
                                                        <label for="kategori_id" class="block text-sm font-medium text-gray-700">Kategori</label>
                                                        <div class="mt-1 rounded-md shadow-sm">
                                                            <select id="kategori_id" name="kategori_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700">
                                                                <option value="">-- Pilih Kategori Pengeluaran --</option>
                                                                @foreach ($kategoriKeuangan as $kategori)
                                                                    <option value="{{ $kategori->kategori_id }}" {{ $kategori->kategori_id == $item->kategori_id ? 'selected' : '' }}>
                                                                        {{ $kategori->nama }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>   
                                                
                                                    <!-- Wrapper Deskripsi -->
                                                    <div class="mb-2">
                                                        <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                                                        <select id="metode_pembayaran" name="metode_pembayaran" 
                                                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                            <option selected="">--Pilih Metode Pembayaran--</option>
                                                            <option value="Transfer" {{ $item->metode_pembayaran == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                                                            <option value="Cash" {{ $item->metode_pembayaran == 'Cash' ? 'selected' : '' }}>Cash</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- Wrapper Foto Kamar -->
                                                <div >
                                                    <label for="bukti_pembayaran" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bukti Pembayaran</label>
                                                        <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" 
                                                            name="bukti_pembayaran" 
                                                            id="bukti_pembayaran" 
                                                            type="file" accept="image/png, image/jpeg, image/jpg">
                                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Format: PNG, JPG, atau JPEG. Maksimal ukuran 2MB per gambar.</p>
                                                </div>
                                                <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                                                    <button id="simpanButton" data-modal-hide="edit-modal" type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="delete-modal-{{ $item->id }}" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-50">
                                <div class="relative p-4 w-full max-w-md max-h-full">
                                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                        <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="delete-modal-{{ $item->id }}">
                                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                            </svg>
                                            <span class="sr-only">Close modal</span>
                                        </button>
                                        <form method="POST" action="{{ route('deletePengeluaran', ['id' => $item->id]) }}" id="updateForm" enctype="multipart/form-data">
                                            @csrf
                                            @method('DELETE')
                                            <div class="p-4 md:p-5 text-center">
                                                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                                </svg>
                                                <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Apakah Yakin Menghapus Pengeluaran Ini?</h3>
                                                <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                                                    Ya, Saya Yakin
                                                </button>
                                                <button data-modal-hide="delete-modal-{{ $item->id }}" type="button" class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Tidak</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
    <script>
        document.querySelectorAll('.jumlah').forEach(function(hargaInput) {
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
