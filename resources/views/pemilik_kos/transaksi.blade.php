<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
    @include('layouts.header')
    @vite('resources/css/app.css') 
</head>
<body class="bg-gray-100 min-h-screen">
    @include('layouts.sidebar')
    <!-- Main content -->
    <div class="p-4 mt-4 sm:ml-64 pt-10">
        <div class="flex flex-col mt-6">
            <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                <div class="w-full md:w-1/2">
                    <form class="flex items-center" method="GET" action="{{route('searchTransaksi')}}">
                        <label for="search" class="sr-only">Search</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="search" name="search" id="search"class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Search" required="">
                        </div>
                    </form>
                </div>
            </div>
            <div class="overflow-x-auto rounded-lg">
                <div class="inline-block min-w-full align-middle">
                    <div class="overflow-hidden shadow sm:rounded-lg">
                        <table id="custom-table" class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                            <thead class="bg-gray-300 dark:bg-gray-700">
                                <tr>
                                    <th class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">No</th>
                                    <th class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white cursor-pointer" data-column="name">
                                        <span class="flex items-center">
                                            Nama Lengkap
                                            <svg id="sortIconNama" class="w-4 h-4 ml-1 transition-transform" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                            </svg>
                                        </span>
                                    </th>
                                    <th class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Nomor Kamar
                                    
                                    </th>
                                    <th class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white cursor-pointer" data-sortable="true" data-column="3">
                                        <span class="flex items-center">
                                            Tanggal
                                            <svg id="sortIconTanggal" class="w-4 h-4 ml-1 transition-transform" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                            </svg>
                                        </span>
                                    </th>
                                    <th class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Bukti Pembayaran</th>
                                    <th class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Status</th>
                                    <th class="p-4 text-xs font-medium text-left text-black-500 uppercase dark:text-white">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800">
                                @foreach ($transaksi as $index => $item)
                                    <tr>
                                        <td class="p-4 text-sm font-normal text-gray-500 dark:text-white">{{ $index + 1 }}</td>
                                        
                                        <!-- Menampilkan Nama -->
                                        <td class="p-4 text-sm font-normal text-gray-500 dark:text-white">
                                            @if ($item->penghuni_id)
                                                {{ $item->penghuni->user->name }} 
                                            @else
                                                {{ $item->user->name }}  
                                            @endif
                                        </td>

                                        <!-- Menampilkan Nomor Kamar -->
                                        <td class="p-4 text-sm font-normal text-gray-500 dark:text-gray-400">
                                            @if ($item->penghuni && $item->penghuni->kamar)
                                                {{ $item->penghuni->kamar->nomor_kamar }} 
                                                ({{ optional($item->penghuni->kamar->tipeKamar)->tipe_kamar }})
                                            @else
                                                Belum Disetujui
                                            @endif
                                        </td>
                                        <!-- Menampilkan Tanggal -->
                                        <td class="p-4 text-sm font-normal text-gray-500 dark:text-white">
                                            {{ $item->tanggal ?? '-' }}
                                        </td>

                                        <!-- Bukti Pembayaran -->
                                        <td class="p-4 text-sm font-semibold text-gray-500 dark:text-white">
                                            @if ($item->keuangan && $item->keuangan->bukti_pembayaran)
                                                <!-- Tombol untuk membuka modal -->
                                                <button 
                                                    data-modal-target="buktiModal-{{ $item->transaksi_id }}" 
                                                    data-modal-toggle="buktiModal-{{ $item->transaksi_id }}"
                                                    class="text-blue-500 hover:underline"
                                                >
                                                    Lihat Bukti
                                                </button>

                                                <!-- Modal Flowbite -->
                                                <div id="buktiModal-{{ $item->transaksi_id }}" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 flex justify-center items-center bg-black bg-opacity-50">
                                                    <div class="relative bg-white rounded-lg shadow-lg max-w-lg w-full">
                                                        <!-- Header Modal -->
                                                        <div class="flex justify-between items-center p-4 border-b">
                                                            <h3 class="text-lg font-semibold text-gray-900">Bukti Pembayaran</h3>
                                                            <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="buktiModal-{{ $item->transaksi_id }}">
                                                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                                </svg>
                                                                <span class="sr-only">Close modal</span>
                                                            </button>
                                                        </div>

                                                        <!-- Body Modal (Menampilkan Gambar) -->
                                                        <div class="overflow-auto max-h-[80vh]">
                                                            <img src="{{ asset('bukti_pembayaran/' . $item->keuangan->bukti_pembayaran) }}" 
                                                                alt="Bukti Pembayaran" 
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

                                        <!-- Status Pembayaran -->
                                        <td class="p-4 text-sm font-normal text-gray-500 dark:text-gray-400">
                                        
                                                {{ $item->status_pembayaran }}
                                            
                                        </td>

                                        <!-- Action Buttons -->
                                        <td class="p-4 text-sm font-semibold text-gray-900 dark:text-white">
                                            @if ($item->status_pembayaran !== 'Disetujui')
                                                <div class="inline-flex rounded-md shadow-sm">
                                                    <form action="{{ route('approveTransaksi', ['transaksi_id' => $item->transaksi_id]) }}" method="POST">
                                                        @csrf
                                                        @method('POST')
                                                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-l-lg hover:bg-green-700">
                                                        Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('rejectTransaksi', ['transaksi_id' => $item->transaksi_id]) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-r-lg hover:bg-red-700">
                                                            Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const table = document.getElementById("custom-table");
            const tbody = table.querySelector("tbody");
            let sortDirections = {}; // Menyimpan status sorting tiap kolom

            function updateSortIcon(column, direction) {
                const iconNama = document.getElementById("sortIconNama");
                const iconTanggal = document.getElementById("sortIconTanggal");

                // Reset ikon ke posisi default
                iconNama.style.transform = "rotate(0deg)";
                iconTanggal.style.transform = "rotate(0deg)";

                // Jika descending, putar ikon 180 derajat
                if (direction === "desc") {
                    if (column === "name") iconNama.style.transform = "rotate(180deg)";
                    if (column === "date") iconTanggal.style.transform = "rotate(180deg)";
                }
            }

            function sortTable(column, type) {
                let rows = Array.from(tbody.rows);
                let currentSort = sortDirections[column] === "asc" ? "desc" : "asc";

                rows.sort((rowA, rowB) => {
                    let a = rowA.cells[column === "name" ? 1 : 3].textContent.trim(); // Ambil data dari kolom Nama atau Tanggal
                    let b = rowB.cells[column === "name" ? 1 : 3].textContent.trim();

                    if (type === "text") {
                        return currentSort === "asc" ? a.localeCompare(b) : b.localeCompare(a);
                    } else if (type === "date") {
                        return currentSort === "asc" ? new Date(a) - new Date(b) : new Date(b) - new Date(a);
                    }
                });

                // Update tampilan tabel, nomor tetap statis
                rows.forEach((row, index) => {
                    row.cells[0].textContent = index + 1; // Update nomor urut
                    tbody.appendChild(row);
                });

                // Simpan status sorting terbaru
                sortDirections[column] = currentSort;

                // Update ikon sorting
                updateSortIcon(column, currentSort);
            }

            // Event Listener untuk sorting
            document.querySelectorAll("th[data-column]").forEach(th => {
                th.addEventListener("click", function () {
                    let column = th.getAttribute("data-column");
                    let type = column === "name" ? "text" : "date";
                    sortTable(column, type);
                });
            });
        });
        </script>
</body>
</html>
