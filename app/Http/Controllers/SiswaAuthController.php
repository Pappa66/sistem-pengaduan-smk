<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SiswaAuthController extends Controller
{
    public function index() { return view('auth.login'); }

    public function unifiedLogin(Request $request) {
        $role = $request->role;

        if ($role == 'siswa') {
            $user = Siswa::where('nis', $request->username)->first(); // Username di form diisi NIS 
            if ($user && Hash::check($request->password, $user->password)) {
                session(['siswa' => $user]);
                return redirect()->route('siswa.dashboard');
            }
        } else {
            // Untuk Petugas/Admin [cite: 20, 103]
            if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
                return redirect('/admin'); // Redirect ke Dashboard Filament
            }
        }
        return back()->with('error', 'Kredensial salah atau akun tidak ditemukan.');
    }

    public function logout() {
        session()->forget('siswa');
        Auth::logout();
        return redirect('/');
    }
}