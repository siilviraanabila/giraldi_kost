<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendapatan</title>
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
                    <div class="flex items-center space-x-4">
                    
                        <a href="{{ route('unduhPendapatan')}}" target="_blank"  class="rounded-lg w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto rounded-lg">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden shadow sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                        <thead class="font-xs bg-gray-300 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">No</th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Nama Lengkap</th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Tanggal</th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Jumlah Pembayaran</th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Role</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800">
                            @foreach ($transaksi as $index => $item)
                                <tr>
                                    <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">{{ $index + 1 }}</td>
                                    <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">
                                        {{ $item->penghuni_id ? $item->penghuni->user->name : $item->user->name }}
                                    </td>
                                    <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">
                                        {{ $item->tanggal ?? '-' }}
                                    </td>
                                    <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">
                                        Rp. {{ number_format(optional($item->penghuni->kamar->tipeKamar)->harga_sewa ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">
                                        {{ $item->user->role }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/@themesberg/flowbite@1.4.4/dist/flowbite.bundle.js"></script>
</body>
</html>
