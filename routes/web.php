<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; 
use App\Models\User;

// 1. HALAMAN DEPAN
Route::get('/', function () {
    return view('welcome');
});

// ====================================================
// 2. BAGIAN AUTENTIKASI (Login, Register, Logout)
// ====================================================

// --- LOGIN ---
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->remember)) {
        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
});

// --- REGISTER (VERSI BERFUNGSI) ---
Route::get('/register', function () {
    return view('auth.register'); 
})->name('register');

Route::post('/register', function (Request $request) {
    // 1. Validasi Input
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'confirmed', 'min:8'], // 'confirmed' butuh input password_confirmation
    ]);

    // 2. Simpan User Baru ke Database
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password), // Password di-acak agar aman
    ]);

    // 3. Langsung Login setelah daftar
    Auth::login($user);

    // 4. Pindahkan ke Dashboard
    return redirect()->route('dashboard');
});

// --- LOGOUT ---
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// ====================================================
// 3. BAGIAN DASHBOARD (Diproteksi Middleware Auth)
// ====================================================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// ====================================================
// 4. KELOLA PENGGUNA (Tanpa Controller)
// ====================================================

Route::get('/kelola-pengguna', function () {
    $users = User::all();
    return view('kelola-pengguna', compact('users'));
})->middleware('auth')->name('kelola-pengguna');

Route::delete('/kelola-pengguna/{id}', function ($id) {
    User::findOrFail($id)->delete();
    return back()->with('success', 'User berhasil dihapus');
})->middleware('auth');

