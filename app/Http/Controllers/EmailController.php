<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApprovalBulananEmail;
use App\Mail\PembayaranDisetujuiEmail;
use App\Models\User;
use App\Models\PenghuniKos;
use App\Models\Transaksi;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    public function sendApprovalBulananEmail($transaksi_id)
    {
        // Ambil data transaksi beserta relasi ke penghuni, kamar, dan tipe kamar
        $transaksi = Transaksi::with([
            'user',
            'penghuni.kamar.tipeKamar'
        ])->findOrFail($transaksi_id);        

        try {
            // Kirim email menggunakan Mailable ApprovalBulananEmail
            Mail::to($transaksi->user->email)->send(new ApprovalBulananEmail($transaksi));

            Log::info("Email approval bulanan berhasil dikirim ke {$transaksi->user->email}.");
            return response()->json(['message' => 'Email approval bulanan berhasil dikirim.']);
        } catch (\Exception $e) {
            Log::error("Gagal mengirim email approval bulanan: " . $e->getMessage());
            return response()->json(['error' => 'Gagal mengirim email.'], 500);
        }
    }

    public function sendApprovalEmail($transaksi_id)
    {
        $transaksi = Transaksi::with('user')->findOrFail($transaksi_id);

        if (!$transaksi) {
            throw new \Exception('Transaksi tidak ditemukan.');
        }

        $user = User::where('users_id', $transaksi->users_id)->first();
        if (!$user) {
            throw new \Exception('User tidak ditemukan.');
        }

        $penghuni = PenghuniKos::where('users_id', $user->users_id)->first();
        if (!$penghuni) {
            throw new \Exception('Penghuni kos tidak ditemukan.');
        }

        if ($transaksi->status_pembayaran !== 'Disetujui') {
            throw new \Exception('Pembayaran belum disetujui.');
        }

        // Kirim email ke calon penghuni kos
        Mail::to($user->email)->send(new PembayaranDisetujuiEmail($user, $penghuni));
    }


}

