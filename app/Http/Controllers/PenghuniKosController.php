<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\Kamar;
use App\Models\TipeKamar;
use App\Models\Keuangan;
use App\Models\PenghuniKos;
use Barryvdh\DomPDF\Facade\Pdf;


class PenghuniKosController extends Controller
{
    function penghunikos()
    {
        $users_id = Auth::user()->users_id;
        $user = User::where('users_id', $users_id)->first();

        return view('penghuni_kos/penghunikos', compact('user'));
    }
    function dashboardPenghuni()
    {
        return view('/penghuni_kos/dashboard');
    }

    function pembayaranPenghuni()
    {   
        $folderPath = public_path('bukti_pembayaran');
        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $currentMonth = now()->startOfMonth();
        $transaksiId = null;

        // Dapatkan penghuni berdasarkan user yang sedang login
        $penghuni = PenghuniKos::where('users_id', auth()->user()->users_id)->first();

        if ($penghuni) {
            // Ambil tanggal masuk dan ubah hari sesuai dengan currentMonth
            $tanggalMasuk = Carbon::parse($penghuni->tanggal_masuk);
            $tanggalPembayaran = $currentMonth->copy()->day($tanggalMasuk->day);

            // Cek apakah penghuni sudah punya pembayaran untuk bulan ini
            $transaksi = Transaksi::firstOrCreate(
                [
                    'users_id' => $penghuni->users_id,
                    'tanggal' => $tanggalPembayaran],
                [
                    'status_pembayaran' => 'Belum Bayar',
                    'bukti_pembayaran' => ''
                ]
            );
            $transaksiId = $transaksi->transaksi_id; // pastikan menggunakan primary key
        } else {
            // Jika penghuni tidak ditemukan, bisa redirect atau memberikan pesan kesalahan
            session()->flash('error', 'Penghuni tidak ditemukan.');
        }

        // Tampilkan semua pembayaran
        $payments = Transaksi::where('transaksi.users_id', $penghuni->users_id)
            ->join('penghuni_kos', 'transaksi.users_id', '=', 'penghuni_kos.users_id')
            ->join('kamar', 'penghuni_kos.nomor_kamar', '=', 'kamar.nomor_kamar')
            ->join('tipe_kamar', 'kamar.tipe_id', '=', 'tipe_kamar.id') 
            ->leftJoin('keuangan', 'transaksi.transaksi_id', '=', 'keuangan.transaksi_id')
            ->select('transaksi.*', 'penghuni_kos.*', 'kamar.*', 'tipe_kamar.*', 'keuangan.metode_pembayaran') // Ambil harga dari tipe_kamar
            ->get();


        // return dd($payments);
        return view('/penghuni_kos/pembayaran', compact('payments', 'transaksiId'));
    }

    public function storePembayaran(Request $request)
    {
        // Validasi form
        $request->validate([
            'metode_pembayaran' => 'required',
            'bukti_pembayaran' => 'image|mimes:jpeg,png,jpg|max:2048',
            'transaksi_id' => 'required|exists:transaksi,transaksi_id',
        ]);

        // Simpan gambar
        $folderPath = public_path('bukti_pembayaran');
        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $namaFoto = $request->input('metode_pembayaran') . '_' . time() . '.' . $request->file('bukti_pembayaran')->extension();
        $request->file('bukti_pembayaran')->move($folderPath, $namaFoto);

        // Ambil transaksi terkait
        $transaksi = Transaksi::findOrFail($request->input('transaksi_id'));

        // Update status transaksi
        $transaksi->update([
            'status_pembayaran' => 'Menunggu Persetujuan',
        ]);
        $penghuni = PenghuniKos::where('users_id', auth()->user()->users_id)->first();

        // Ambil harga sewa kamar berdasarkan nomor kamar
        $hargaSewa = TipeKamar::join('kamar', 'tipe_kamar.id', '=', 'kamar.tipe_id')
            ->where('kamar.nomor_kamar', $penghuni->nomor_kamar)
            ->value('tipe_kamar.harga_sewa');

        if (!$hargaSewa) {
            return redirect()->back()->with('error', 'Harga sewa tidak ditemukan.');
        }

        // Simpan ke tabel keuangan sebagai Pendapatan
        Keuangan::create([
            'tipe' => 'Pendapatan',
            'kategori_id' => 6, // ID kategori 'Sewa Kamar', pastikan sesuai di DB
            'deskripsi' => 'Pembayaran sewa kamar oleh ',
            'jumlah' => $hargaSewa,
            'metode_pembayaran' => $request->input('metode_pembayaran'),
            'bukti_pembayaran' => $namaFoto,
            'transaksi_id' => $transaksi->transaksi_id,
            'tanggal' => now(),
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil ditambahkan dan masuk ke keuangan');
    }
    
    // public function unduhPembayaran()
    // {
    //     $penghuni = PenghuniKos::where('users_id', auth()->user()->users_id)->first();
        
    //     $payments = Transaksi::where('transaksi.users_id', $penghuni->users_id)
    //         ->join('penghuni_kos', 'transaksi.users_id', '=', 'penghuni_kos.users_id')
    //         ->join('kamar', 'penghuni_kos.nomor_kamar', '=', 'kamar.nomor_kamar')
    //         ->join('tipe_kamar', 'kamar.tipe_id', '=', 'tipe_kamar.id') // Sesuaikan dengan tipe_id
    //         ->select('transaksi.*', 'penghuni_kos.*', 'kamar.*', 'tipe_kamar.*') // Ambil harga dari tipe_kamar
    //         ->get();

    //     $pdf = Pdf::loadView('penghuni_kos/unduhPembayaran', compact('payments'))
    //         ->setPaper('a4', 'portrait'); 

    //     return $pdf->download('Pembayaran_PenghuniKost.pdf');
    // }
}
