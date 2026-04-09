<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\Kamar;
use App\Models\TipeKamar;
use App\Models\PenghuniKos;
use App\Models\Keuangan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CalonPenghuniKosController extends Controller
{
    function calonpenghunikos()
    {
        $users_id = Auth::user()->users_id;
        $user = User::where('users_id', $users_id)->first();

        return view('calon_penghuni_kos/calonpenghunikos', compact('user'));
    }
    function dashboardCalon()
    {
        $tipeKamar = TipeKamar::with(['fotos', 'kamars'])->get();
            
        return view('calon_penghuni_kos/dashboard', compact('tipeKamar'));
    }
    public function pemesananKamar(Request $request)
    {
        $tipeKamars = TipeKamar::with(['kamars' => function ($query) {
            $query->where('status', 'Tersedia')->orderBy('nomor_kamar', 'asc');
        }])->get();

        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil tanggal dari request (kalau tidak ada pakai tanggal sekarang)
        $tanggal = $request->input('tanggal', now()->format('Y-m-d'));

        // Cek apakah pengguna sudah memiliki transaksi yang belum disetujui
        $transaksi = Transaksi::where('users_id', $user->users_id)
            ->where('status_pembayaran', 'Belum Bayar')
            ->first();

        if (!$transaksi) {
            // Buat transaksi kosong jika belum ada
            $transaksi = new Transaksi([
                'users_id' => $user->users_id,
                'tanggal' => $tanggal,
                'status_pembayaran' => 'Belum Bayar',
                'bukti_pembayaran' => null,
            ]);
        }

        return view('calon_penghuni_kos/pemesanan', compact('transaksi', 'tipeKamars'));
    }

    public function storePemesanan(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'metode_pembayaran' => 'required',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nomor_kamar' => 'required|exists:kamar,nomor_kamar',
        ]);

        // Cari user yang sedang melakukan pemesanan
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari kamar yang tersedia
        $kamar = Kamar::where('nomor_kamar', $request->nomor_kamar)
            ->where('status', 'Tersedia')
            ->first();

        if (!$kamar) {
            return back()->withErrors(['nomor_kamar' => 'Nomor kamar tidak tersedia atau sudah dipesan.']);
        }

        // Simpan bukti pembayaran
        $folderPath = public_path('bukti_pembayaran');
        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $buktiPembayaran = $request->file('bukti_pembayaran');
        $namaFoto = $request->metode_pembayaran . '_' . time() . '.' . $buktiPembayaran->getClientOriginalExtension();
        $buktiPembayaran->move($folderPath, $namaFoto);

        // Cek apakah user sudah ada di penghuni_kos
        $penghuni = PenghuniKos::where('users_id', $user->users_id)->first();

        if (!$penghuni) {
            $penghuni = PenghuniKos::create([
                'users_id' => $user->users_id,
                'nomor_kamar' => $request->nomor_kamar,
                'tanggal_masuk' => $request->tanggal,
            ]);
        } else {
            $penghuni->update([
                'nomor_kamar' => $request->nomor_kamar,
            ]);
        }

        // Buat transaksi baru
        $transaksi = Transaksi::create([
            'users_id' => $user->users_id,
            'tanggal' => $request->tanggal,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $namaFoto,
            'status_pembayaran' => 'Menunggu Persetujuan',
        ]);

        //  Ambil harga sewa kamar
        $hargaSewa = TipeKamar::join('kamar', 'tipe_kamar.id', '=', 'kamar.tipe_id')
            ->where('kamar.nomor_kamar', $request->nomor_kamar)
            ->value('tipe_kamar.harga_sewa');

        if (!$hargaSewa) {
            return redirect()->back()->with('error', 'Harga sewa tidak ditemukan.');
        }

        // Simpan ke tabel keuangan
        Keuangan::create([
            'tipe' => 'Pendapatan',
            'kategori_id' => 6, // ID kategori 'Sewa Kamar', pastikan sesuai di DB
            'deskripsi' => 'Pemesanan kamar oleh ' . $user->name,
            'jumlah' => $hargaSewa,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $namaFoto,
            'transaksi_id' => $transaksi->transaksi_id,
            'tanggal' => now(),
        ]);

        return redirect()->back()->with('success', 'Pemesanan berhasil!');
    }
}
