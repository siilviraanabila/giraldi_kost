<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Kamar Kos</title>
    @include('layouts.header')
    @vite('resources/css/app.css') 
<body>
    <div class="bg-gray-100 min-h-screen">
        @include('layouts.sidebar')
        <div class="p-2 mt-2 sm:ml-64 pt-10">
            <div class="flex flex-col mt-10">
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

                    @if (session('success'))
                        <div class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800" role="alert">
                            <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                            </svg>
                            <span class="font-medium">Berhasil!</span> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('storePemesanan')}}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="transaksi_id" value="{{ $transaksi->transaksi_id }}">
                        <!-- Nama Lengkap -->
                        <div>
                            <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ auth()->user()->name }}" 
                                class="mt-1 bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                                disabled>
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal Masuk</label>
                                <input type="date" name="tanggal"
                                value="{{ old('tanggal', $transaksi->tanggal ?? now()->format('Y-m-d')) }}"
                                min="{{ now()->format('Y-m-d') }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>

                            <!-- Pekerjaan -->
                            <div>
                                <label for="no_telepon" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                                <input type="text" id="no_telepon" name="no_telepon"
                                    pattern="^08[0-9]{8,11}$"
                                    maxlength="13"
                                    title="Nomor telepon harus dimulai dengan 08 dan terdiri dari 10-13 digit angka"
                                    required
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    placeholder="Contoh: 081234567890">
                            </div>
                        </div>

                        <!-- Tipe Kamar -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="nomor_kamar" class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
                                <select id="nomor_kamar" name="nomor_kamar"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="">-- Pilih Nomor Kamar --</option>
                                    @foreach ($tipeKamars as $tipeKamar)
                                        @foreach ($tipeKamar->kamars->where('status', 'Tersedia')->sortBy('nomor_kamar') as $kamar)
                                            <option value="{{ $kamar->nomor_kamar }}">
                                                {{ $kamar->nomor_kamar }} (Tipe: {{ $tipeKamar->tipe_kamar }})
                                            </option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                            <!-- Pembayaran -->
                            <div>
                                <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                                <select id="metode_pembayaran" name="metode_pembayaran" 
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option selected="">--Pilih Metode Pembayaran--</option>
                                    <option value="Transfer">Transfer</option>
                                    <option value="Cash">Cash</option>
                                </select>
                            </div>

                        </div>

                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4 text-sm text-blue-800 rounded">
                            <p><strong>Silakan transfer ke rekening berikut:</strong></p>
                            <p>Bank Mandiri - 1350096021793 a.n. Nita Fatimah</p>
                        </div>

                        <!-- Bukti Upload -->
                        <div>
                            <label for="bukti_pembayaran" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bukti Pembayaran</label>
                            <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" 
                                aria-describedby="file_input_help" 
                                name="bukti_pembayaran" 
                                id="bukti_pembayaran" 
                                type="file">
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Format: PNG, JPG, atau JPEG. Maksimal ukuran 2MB per gambar.</p>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit" 
                                class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600 focus:ring focus:ring-blue-300">
                                Kirim Formulir
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
    
</head>