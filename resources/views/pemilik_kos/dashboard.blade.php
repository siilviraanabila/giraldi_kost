<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik Kos</title>
    @include('layouts.header')
    @vite('resources/css/app.css') 
</head>
<body class="bg-gray-100 min-h-screen">
    @include('layouts.sidebar')
    <!-- Main content -->
    <div class="p-2 mt-2 sm:ml-64 pt-10">
        <div class="min-h-screen bg-gray-100 p-6">
            <div class="flex flex-col mt-6">
                <div class="max-w-7xl mx-auto">
                    <div class="grid grid-cols-4 gap-4">
                        <!-- Kamar Tersedia -->
                        <div class="bg-white shadow rounded-lg p-6 text-center">
                            <h2 class="text-base font-semibold text-gray-700">Jumlah Kamar Tersedia</h2>
                            <p class="text-4xl font-bold text-green-500 mt-2">{{ $jumlahKamarTersedia }}</p>
                        </div>

                        @foreach ($tipeKamars as $tipe)
                            <div class="bg-white shadow rounded-lg p-6 text-center">
                                <h3 class="text-lg font-semibold text-gray-700">Tipe {{ $tipe->tipe_kamar }}</h3>
                                <p class="text-4xl font-bold text-blue-500 mt-2">{{ $tipe->jumlah_tersedia }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Bagian Pendapatan & Pengeluaran -->
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <!-- Jumlah Pendapatan -->
                        <div class="bg-white shadow rounded-lg p-6 text-center">
                            <h2 class="text-lg font-semibold text-gray-700">Jumlah Pendapatan</h2>
                            <p class="text-4xl font-bold text-green-500 mt-2">Rp. {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        </div>

                        <!-- Jumlah Pengeluaran -->
                        <div class="bg-white shadow rounded-lg p-6 text-center">
                            <h2 class="text-lg font-semibold text-gray-700">Jumlah Pengeluaran</h2>
                            <p class="text-4xl font-bold text-red-500 mt-2">Rp. {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>
