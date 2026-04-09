<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengeluaran Kos Giraldi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px; /* menambahkan ruang antara isi sel dengan batas */
            text-align: left;
            word-wrap: break-word;
        }
        th {
            background-color: #f2f2f2;
        }
        h1 {
            text-align: center;
        }
        @media print {
            th, td {
                padding: 6px; 
                font-size: 9px; 
            }
            h1 {
                font-size: 16px; 
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pengeluaran Kost Giraldi</h1>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jumlah Pengeluaran</th>
                    <th>Kategori</th>
                    <th>Metode Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengeluaran as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal ?? '-' }}</td>
                    <td>Rp. {{$item->jumlah}}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->metode_pembayaran }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>