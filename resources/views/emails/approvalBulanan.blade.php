<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Disetujui</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
    <div style="background-color: #ffffff; max-width: 600px; margin: auto; padding: 30px; border-radius: 8px;">
        <h2 style="color: #333;">Halo, {{ $transaksi->user->name }}</h2>
        <p>Pembayaran Anda untuk bulan ini telah <strong>disetujui</strong>.</p>

        <h4>🧾 Rincian Pembayaran:</h4>
        <ul>
            <li><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal)->translatedFormat('d F Y') }}</li>
            <li><strong>Jumlah:</strong> 
                Rp {{ number_format($transaksi->penghuni->kamar->tipeKamar->harga_sewa, 0, ',', '.') }}
            </li>
            <li><strong>Status:</strong> {{ $transaksi->status_pembayaran }}</li>
        </ul>

        <p>Terima kasih atas ketepatan waktu pembayaran Anda. Jika ada pertanyaan, silakan hubungi pemilik kos (08132510091).</p>

        <p style="margin-top: 30px;">Salam hangat,<br><strong>GiraldiKost</strong></p>
    </div>
</body>
</html>
