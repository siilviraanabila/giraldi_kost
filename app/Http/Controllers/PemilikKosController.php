<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\PenghuniKos;
use App\Models\FotoKamar;
use App\Models\TipeKamar;
use App\Models\Keuangan;
use App\Models\KategoriKeuangan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class PemilikKosController extends Controller
{
    function pemilikkos()
    {
        $users_id = Auth::user()->users_id;
        $user = User::where('users_id', $users_id)->first();

        return view('pemilik_kos/pemilikkos', compact('user'));
    }
    public function dashboardPemilik()
    {
        
        $jumlahKamarTersedia = Kamar::where('status', 'Tersedia')->count();

        // Ambil semua tipe kamar dan hitung jumlah kamar tersedia untuk setiap tipe
        $tipeKamars = TipeKamar::withCount(['kamars as jumlah_tersedia' => function ($query) {
            $query->where('status', 'Tersedia');
        }])->get();

        // Hitung total pendapatan berdasarkan transaksi yang telah melakukan pembayaran
        $totalPendapatan = Transaksi::where('status_pembayaran', 'Disetujui') // Ambil transaksi yang sudah disetujui
            ->join('penghuni_kos', 'transaksi.users_id', '=', 'penghuni_kos.users_id') // Hubungkan transaksi ke penghuni_kos
            ->join('kamar', 'penghuni_kos.nomor_kamar', '=', 'kamar.nomor_kamar') // Hubungkan penghuni_kos ke kamar
            ->join('tipe_kamar', 'kamar.tipe_id', '=', 'tipe_kamar.id') // Hubungkan kamar ke tipe_kamar
            ->sum('tipe_kamar.harga_sewa');
        
        $totalPengeluaran = Keuangan::where('tipe', 'pengeluaran')->sum('jumlah');
            
        return view('pemilik_kos/dashboard', compact('jumlahKamarTersedia', 'tipeKamars', 'totalPendapatan', 'totalPengeluaran')
        );
    }

    function getDaftarAkun()
    {
        $user = User::orderBy('name', 'asc')->get();

        // dd($user);

        return view('/pemilik_kos/daftarAkun', compact('user'));
    }
    public function storeTambahAkun(Request $request)
    {
        // Validasi form
        $validatedData = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'name' => 'required|min:3|max:255', // Menggunakan 'name' agar konsisten dengan form
            'role' => 'required|in:penghuni_kos,calon_penghuni_kos',
            'password' => 'required|string|min:6|max:10',
        ]);

        // Simpan data akun
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'role' => $validatedData['role'],
            'password' => Hash::make($validatedData['password']),
        ]);
        
        return redirect()->back()->with('success', 'Akun berhasil ditambahkan');
    }

    public function updateAkun(Request $request, $id) 
    {
        $user = User::findOrFail($id); // Akan melempar 404 jika user tidak ditemukan

        // Validasi input
        $validatedData = $request->validate([
            'email' => 'required|email|max:255|unique:users,email,' . $id . ',users_id', // Cek agar email unik kecuali untuk user saat ini
            'name' => 'required|min:3|max:255',
            'role' => 'required|in:calon_penghuni_kos,penghuni_kos', // Hanya boleh dua opsi ini
            'password' => 'nullable|string|min:6|max:10',
        ]);

        // Update data user
        $user->email = $validatedData['email'];
        $user->name = $validatedData['name'];
        $user->role = $validatedData['role'];

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = bcrypt($validatedData['password']);
        }

        $user->save();

        return redirect()->back()->with('success', 'Akun berhasil diperbarui');
    }

    function deleteAkun($id)
    {
    $user = User::where('users_id', $id)->delete();

    return redirect()->back()->with('success', 'Akun berhasil dihapus');
    }

    public function searchAkun(Request $request)
    {
        // Ambil kata kunci dari input
        $keyword = $request->input('search');
        
        // Query pencarian kamar berdasarkan tipe kamar atau deskripsi
        $user = User::where('name', 'like', "%$keyword%")
                      ->orWhere('email', 'like', "%$keyword%")
                      
                      ->orWhere('role', 'like', "%$keyword%")
                      ->get();
        
        // Kembalikan hasil ke view
        return view('/pemilik_kos/daftarAkun', compact('user'));
    }

    

    public function search(Request $request)
    {
        // Ambil kata kunci dari input
        $keyword = $request->input('search');
        
        // Query pencarian kamar berdasarkan tipe kamar atau deskripsi
        $kamar = TipeKamar::where('tipe_kamar', 'like', "%$keyword%")
                      ->orWhere('deskripsi', 'like', "%$keyword%")
                      ->orWhere('harga_sewa', 'like', "%$keyword%")
                      ->get();
        
        // Kembalikan hasil ke view
        return view('/pemilik_kos/tambahKamar', compact('kamar'));
    }

    public function transaksi()
    {
        $transaksi = Transaksi::with(['user', 'penghuni.kamar', 'penghuni.kamar.tipeKamar', 'keuangan'])->get();

        return view('/pemilik_kos/transaksi', compact('transaksi'));
    }

    public function searchTransaksi(Request $request)
    {
        $query = $request->input('search');

        // Cari transaksi berdasarkan nama penghuni atau nomor kamar
        $transaksi = Transaksi::whereHas('penghuni.user', function ($q) use ($query) {
            $q->where('name', 'like', "%$query%"); // Pastikan kolom nama di tabel users benar
        })
        ->orWhereHas('penghuni', function ($q) use ($query) {
            $q->where('nomor_kamar', 'like', "%$query%");
        })
        ->orWhere('status_pembayaran', 'like', "%$query%")
        ->get();

        return view('/pemilik_kos/transaksi', compact('transaksi'));
    }

    public function approveTransaksi($transaksi_id)
    {
        $transaksi = Transaksi::with('user')->findOrFail($transaksi_id);

        if (!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        $user = $transaksi->user;

        // Update status pembayaran
        $transaksi->status_pembayaran = 'Disetujui';
        $transaksi->save();

        // Cek apakah user adalah calon penghuni atau sudah penghuni aktif
        if ($user->role !== 'penghuni_kos') {
            $user->role = 'penghuni_kos';
            $user->save();
        
            try {
                $emailController = new EmailController();
                // Karena ini baru disetujui jadi penghuni, kirim email SELAMAT
                $emailController->sendApprovalEmail($transaksi_id);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Transaksi disetujui, tetapi email calon penghuni gagal dikirim: ' . $e->getMessage());
            }
        
            return redirect()->back()->with('success', 'Transaksi calon penghuni berhasil disetujui dan role diperbarui.');
        } else {
            try {
                $emailController = new EmailController();
                // Karena sudah penghuni, kirim email tagihan rutin
                $emailController->sendApprovalBulananEmail($transaksi_id);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Transaksi disetujui, tetapi email bulanan gagal dikirim: ' . $e->getMessage());
            }
        
            return redirect()->back()->with('success', 'Transaksi bulanan penghuni berhasil disetujui.');
        }        
    }



    public function rejectTransaksi($transaksi_id)
    {
        $transaksi = Transaksi::findOrFail($transaksi_id);

        if (!$transaksi->penghuni_id) { // Calon Penghuni
            PenghuniKos::where('users_id', $transaksi->users_id)->delete();
        }

        $transaksi->delete();

        return redirect()->back()->with('error', 'Transaksi ditolak dan data dihapus.');
    }

    function pendapatan()
    {
        $transaksi = Transaksi::with(['user', 'penghuni.kamar.tipeKamar'])
        ->where('status_pembayaran', 'disetujui')
        ->get();

        return view('pemilik_kos/pendapatan', compact('transaksi'));
    }
    public function unduhPendapatan()
    {
        $transaksi = Transaksi::with(['user', 'penghuni.kamar.tipeKamar'])
            ->where('status_pembayaran', 'disetujui') // Hanya transaksi yang disetujui
            ->get();

        $pdf = Pdf::loadView('pemilik_kos/unduhPendapatan', compact('transaksi'))
            ->setPaper('a4', 'portrait'); // Sesuaikan ukuran kertas

        return $pdf->download('Pendapatan_Kos_Giraldi.pdf');
    }
    function pengeluaran(Request $request)
    {
        $pengeluaran = Keuangan::with('kategori')
        ->where('tipe', 'Pengeluaran') 
        ->get();

        $kategoriKeuangan = KategoriKeuangan::all();

        $folderPath = public_path('bukti_pembayaran');
        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        return view('pemilik_kos/pengeluaran', compact('pengeluaran', 'kategoriKeuangan'));
    }

    public function unduhPengeluaran()
    {
        $pengeluaran = Keuangan::all();

        $pdf = Pdf::loadView('pemilik_kos/unduhPengeluaran', compact('pengeluaran'))
            ->setPaper('a4', 'portrait'); // Sesuaikan ukuran kertas

        return $pdf->download('Pengeluaran_Kos_Giraldi.pdf');
    }
   
    public function storePengeluaran(Request $request)
    {
        // Bersihkan nilai 'Rp ' dan titik dari input jumlah
        $request->merge([
            'jumlah' => preg_replace('/[^\d]/', '', $request->jumlah)
        ]);

        // Validasi input
        $request->validate([
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori_keuangan,kategori_id',
            'metode_pembayaran' => 'required',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Simpan bukti pembayaran jika ada
        $folderPath = public_path('bukti_pembayaran');
        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $namaFoto = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $namaFoto = $request->input('metode_pembayaran') . '_' . time() . '.' . $request->file('bukti_pembayaran')->extension();
            $request->file('bukti_pembayaran')->move($folderPath, $namaFoto);
        }

        // Simpan ke tabel keuangan
        try {
            Keuangan::create([
                'tipe' => 'Pengeluaran',
                'tanggal' => $request->tanggal,
                'jumlah' => $request->jumlah,
                'kategori_id' => $request->kategori_id,
                'metode_pembayaran' => $request->metode_pembayaran,
                'bukti_pembayaran' => $namaFoto,
            ]);
        
            return redirect()->back()->with('success', 'Pengeluaran berhasil disimpan.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan pengeluaran: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menyimpan pengeluaran.');
        }
        
    }


    public function editPengeluaran($id)
    {
        $pengeluaran = Keuangan::findOrFail($id); 
        return view('pemilik_kos/pengeluaran', compact('pengeluaran'));
    }

    public function updatePengeluaran(Request $request, $id)
    {
        $request->merge([
            'jumlah' => preg_replace('/[^\d]/', '', $request->jumlah)
        ]);

        $request->validate([
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori_keuangan,kategori_id',
            'metode_pembayaran' => 'required',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
    
        $pengeluaran = Keuangan::findOrFail($id);
    
        // Hapus bukti pembayaran lama jika ada file baru di-upload
        if ($request->hasFile('bukti_pembayaran')) {
            // Hapus file lama jika ada
            if (!empty($pengeluaran->bukti_pembayaran)) {
                $oldFile = public_path('bukti_pembayaran/' . $pengeluaran->bukti_pembayaran);
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }
    
            // Upload file baru
            $file = $request->file('bukti_pembayaran');
            $fileName = $request->input('metode_pembayaran') . '_' . time() . '.' . $file->extension();
            $file->move(public_path('bukti_pembayaran'), $fileName);
    
            // Simpan nama file ke database
            $pengeluaran->bukti_pembayaran = $fileName;
        }
    
        // Update data pengeluaran
        $pengeluaran->update([
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'kategori_id' => $request->kategori_id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $pengeluaran->bukti_pembayaran, // Update file jika ada
        ]);
    
        return redirect()->back()->with('success', 'Pengeluaran berhasil diperbarui!');
    }
    function deletePengeluaran($id)
    {
    $pengeluaran = Keuangan::where('id', $id)->delete();

    return redirect()->back()->with('success', 'Pengeluaran berhasil dihapus');
    }
    
    function tambahKamar()
    { 
        $tipeKamars = TipeKamar::with('kamars')->get();
        $kamar = Kamar::all();

        return view('pemilik_kos/tambahKamar', compact('tipeKamars',  'kamar'));
    }
    function storeTambahKamar(Request $request)
    { 
        // Validasi data
        $request->validate([
            'tipe_kamar' => 'required|exists:tipe_kamar,id', // Memastikan tipe_kamar sesuai dengan tabel tipe_kamar
            'nomor_kamar' => 'required|numeric|unique:kamar,nomor_kamar', // Pastikan nomor_kamar unik
        ]);

        // Simpan data ke database
        Kamar::create([
            'tipe_id' => $request->tipe_kamar,
            'nomor_kamar' => $request->nomor_kamar,
            'status' => 'Tersedia', // Default status
        ]);

        // Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function updateKamar(Request $request, $nomor_kamar)
    {
        // Validasi nomor kamar
        $kamar = Kamar::where('nomor_kamar', $nomor_kamar)->firstOrFail();

        // Ubah status kamar
        $kamar->status = $request->status;
        $kamar->save();

        // Redirect kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Status kamar berhasil diperbarui.');
    }


    function kamarKos()
    { 
        $tipeKamar = TipeKamar::with(['fotos', 'kamars'])->get();

        $folderPath = public_path('foto_kamar');
            if (!is_dir($folderPath)) {
                mkdir($folderPath, 0777, true);
            }
        // dd($tipeKamar);
        return view('pemilik_kos/kamarKos', compact('tipeKamar'));
    }
    function storeTipeKamar(Request $request)
    {
        $request->merge([
            'harga_sewa' => preg_replace('/[^\d]/', '', $request->harga_sewa)
        ]);

        $request->validate([
            'harga_sewa' => 'required|numeric',
            'deskripsi' => 'required|string',
            'gambar.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        // Cek tipe_kamar terakhir
        $lastRoom = TipeKamar::orderBy('id', 'desc')->first();
        $nextType = $lastRoom ? chr(ord($lastRoom->tipe_kamar) + 1) : 'A';
    
        // Simpan data ke tabel tipe_kamar
        $tipeKamar = TipeKamar::create([
            'tipe_kamar' => $nextType,
            'harga_sewa' => $request->input('harga_sewa'),
            'deskripsi' => $request->input('deskripsi'),
        ]);
    
        // Simpan gambar (jika ada)
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $namaFoto = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('foto_kamar'), $namaFoto);
    
                FotoKamar::create([
                    'tipe_id' => $tipeKamar->id,
                    'file_name' => $namaFoto,
                ]);
            }
        }    

        return redirect()->back()->with('success', 'Kamar berhasil ditambahkan!');
    }

    public function editTipeKamar($id)
    {
        
        $tipeKamar = TipeKamar::findOrFail($id); // Cari tipe kamar berdasarkan ID
        return view('pemilik_kos/kamarKos', compact('tipeKamar'));
    }

    public function updateTipeKamar(Request $request, $id)
    {
        $request->merge([
            'harga_sewa' => preg_replace('/[^\d]/', '', $request->harga_sewa)
        ]);
        
        $request->validate([
            'tipe_kamar' => 'required|string|max:255',
            'harga_sewa' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'gambar.*' => 'image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB per gambar
        ]);

        $tipeKamar = TipeKamar::findOrFail($id);

        // Update data tipe kamar
        $tipeKamar->tipe_kamar = $request->tipe_kamar;
        $tipeKamar->harga_sewa = $request->harga_sewa;
        $tipeKamar->deskripsi = $request->deskripsi;

        // Hapus foto lama dari database & storage
        foreach ($tipeKamar->fotos as $foto) {
            $fotoPath = public_path('foto_kamar/' . $foto->file_name);
            if (file_exists($fotoPath)) {
                unlink($fotoPath); // Hapus file fisik
            }
            $foto->delete(); // Hapus dari database
        }

        // Jika ada gambar baru, upload gambar
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $namaFoto = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('foto_kamar'), $namaFoto);

                FotoKamar::create([
                    'tipe_id' => $tipeKamar->id,
                    'file_name' => $namaFoto,
                ]);
            }
        }

        $tipeKamar->save(); // Simpan perubahan

        return redirect()->back()->with('success', 'Tipe Kamar berhasil diperbarui!');
    }

    public function deleteKamar($id)
    {
        // Ambil model dulu
        $tipeKamar = TipeKamar::findOrFail($id);

        // Hapus gambar jika ada
        if (!empty($tipeKamar->gambar)) {
            $gambarArray = json_decode($tipeKamar->gambar, true);
            if (is_array($gambarArray)) {
                foreach ($gambarArray as $gambar) {
                    $path = public_path('foto_kamar/' . $gambar); // ← tambahkan slash!
                    if (File::exists($path)) {
                        File::delete($path);
                    }
                }
            }
        }

        $tipeKamar->delete();

        return redirect()->back()->with('success', 'Tipe Kamar berhasil dihapus!');
    }
}
