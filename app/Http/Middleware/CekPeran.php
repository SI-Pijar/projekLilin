<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $user = $request->user(); // # ambil data user yang sedang login

        if (! $user) { // # jika user belum login, redirect ke halaman login
            return redirect()->route('masuk'); // ## redirect user yang belum login ke halaman login
        }

        if ($user->status !== 'aktif') { // # jika user sedang dinonaktifkan admin, logout dan redirect ke halaman login dengan pesan error
            Auth::logout(); // # logout user yang sedang login
            $request->session()->invalidate(); // # hapus session user yang sedang login
            $request->session()->regenerateToken(); // # hapus token csrf user yang sedang login

            return redirect()->route('masuk')->withErrors(['email' => 'Akun Anda sedang dinonaktifkan admin.']); // ## redirect user yang sedang dinonaktifkan admin ke halaman login dengan pesan error
        }

        if (! in_array($user->role, $peran, true)) { // # jika peran user tidak sesuai dengan peran yang diizinkan, abort dengan status 403
            abort(403, 'Halaman ini khusus '.implode(' atau ', $peran).'.'); // ## abort dengan status 403 dan pesan error
        }

        return $next($request); // ## lanjutkan ke request berikutnya
    }
}
