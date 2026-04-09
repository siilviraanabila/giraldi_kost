<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat! Anda Resmi Menjadi Penghuni Kos</title>
</head>
<body>
    <h2>Halo, {{ $user->name }}</h2>
    <p>Selamat! Pembayaran Anda telah disetujui, dan Anda resmi menjadi penghuni kos.</p>
    <p>Detail Kos Anda:</p>
    <ul>
        <li><strong>Nama:</strong> {{ $user->name }}</li>
        <li><strong>Kamar:</strong> {{ $penghuni->kamar->nomor_kamar }} ({{ $penghuni->kamar->tipeKamar->tipe_kamar }})</li>
        <li><strong>Status:</strong> Penghuni Kos</li>
    </ul>
    <p>Silakan hubungi pemilik kos jika ada pertanyaan lebih lanjut ((08132510091)).</p>
    <p>Terima kasih!</p>
</body>
</html>
