<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menangani Proses Register Multi-Step
    public function register(Request $request)
    {
        // 1. Validasi Input Gabungan (Langkah 1 & Langkah 2)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            
            // Aturan Nullable (Dilepaskan dari required)
            'nama_tiktok' => 'nullable|string',
            'url_tiktok' => 'nullable|string',
            'foll_tiktok' => 'nullable|integer',
            'gmv_tt' => 'nullable|integer',
            
            'nama_ig' => 'nullable|string',
            'url_ig' => 'nullable|string',
            'foll_ig' => 'nullable|integer',
            
            'nama_shopee' => 'nullable|string',
            'url_shopee' => 'nullable|string',
            'foll_shopee' => 'nullable|integer',
            'gmv_shopee' => 'nullable|integer',
            
            // Tetap Wajib diisi
            'provinsi' => 'required|string',
            'gender' => 'required|string',
            'contact' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            // 2. Simpan Akun Utama ke tabel `users`
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // 3. Simpan Profil ke tabel `affiliator` dengan menyertakan `id_user`
            DB::table('affiliator')->insert([
                'id_user' => $user->id,
                'nama_tiktok' => $request->nama_tiktok,
                'url_tiktok' => $request->url_tiktok,
                'foll_tiktok' => $request->foll_tiktok,
                'nama_ig' => $request->nama_ig,
                'url_ig' => $request->url_ig,
                'foll_ig' => $request->foll_ig,
                'nama_shopee' => $request->nama_shopee,
                'url_shopee' => $request->url_shopee,
                'foll_shopee' => $request->foll_shopee,
                'gmv_tt' => $request->gmv_tt,
                'gmv_shopee' => $request->gmv_shopee,
                'provinsi' => $request->provinsi,
                'gender' => $request->gender,
                'contact' => $request->contact,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            // 4. Otomatis Login setelah daftar sukses
            Auth::login($user);

            // 5. Dialihkan ke route dashboard (Controller dashboard yang akan menentukan view-nya nanti)
            return redirect()->route('dashboard')->with('success', 'Akun berhasil didaftarkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal mendaftarkan akun: ' . $e->getMessage()])->withInput();
        }
    }

    // Menangani Proses Login
    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Coba Autentikasi
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); 

            return redirect()->route('dashboard');
        }

        // 3. Jika gagal autentikasi akun
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Menangani Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
}