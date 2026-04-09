<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\TipeKamar;
use Illuminate\Support\Facades\Hash;

class SesiController extends Controller
{
    function index()
    {
        return view('login');
    }

    // function pemilikkos()
    // {
    //     if (Auth::check()) {
    //         // Jika pengguna sudah masuk, arahkan mereka ke halaman yang sesuai dengan rolenya
    //         switch (Auth::user()->role) {
    //             case 'pemilik_kos':
    //                 return redirect()->route('pemilik.dashboard');
    //             case 'penghuni_kos':
    //                 return redirect()->route('penghuni.dashboard');
    //             case 'calon_penghuni_kos':
    //                 return redirect()->route('calon.dashboard');
    //             default:
    //                 return redirect('/logout');
    //         }
    //     }
    //     return view('login');
    // }

    function login(Request $request)
    {
        $request->validate([
            'credential' => 'required',
            'password' => 'required',
        ], [
            'credential.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $infologin = [
            'email' => $request->credential,
            'password' => $request->password,
        ];

        $emailExists = isset($infologin['email']) ? User::where('email', $infologin['email'])->exists() : false;

        if (!$emailExists) {
            return redirect()->back()->withErrors('Email belum terdaftar')->withInput();
        }

        if (Auth::attempt($infologin)) {
            $request->session()->regenerate();
            $user = Auth::user();
            // dd($user);

            // Setelah melakukan pengecekan, lanjutkan dengan rute sesuai peran
            switch ($user->role) {
                case 'pemilik_kos':
                    return redirect()->route('pemilik.dashboard');
                case 'penghuni_kos':
                    return redirect()->route('pembayaranPenghuni');
                case 'calon_penghuni_kos':
                    return redirect()->route('calon.dashboard');
                default:
                    return redirect('/logout');
            }
        } else {
            return redirect()->back()->withErrors('Email dan Password yang dimasukkan tidak sesuai')->withInput();
        }
    }

    function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function getRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'name' => 'required|min:3|max:255',
            'password' => 'required|string|min:6|max:10',
        ]);

        User::create([
            'email' => $validatedData['email'],
            'name' => $validatedData['name'],
            'role' => 'calon_penghuni_kos', 
            'password' => Hash::make($validatedData['password']),
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }
    function welcome()
    {
        return view('welcome');
    }
}
