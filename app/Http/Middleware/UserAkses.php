<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class userAkses
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $roles)
    {
        if (!Auth::check()) {
            return redirect('/'); // Jika belum login, arahkan ke halaman utama
        }
    
        $user = Auth::user();
    
        if (in_array($user->role, explode('|', $roles))) {
            return $next($request);
        }

        return $this->redirectToRolePage($user);
    }

    protected function redirectToRolePage($user)
    {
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
    }
}; 
