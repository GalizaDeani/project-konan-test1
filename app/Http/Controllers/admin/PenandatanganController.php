<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PenandatanganController extends Controller
{
    /**
     * Menampilkan halaman utama (tabel) Penandatanganan
     */
    public function index()
{
    // Membuat variabel array kosong agar view tidak error saat me-looping data
    $penandatangan = []; 

    // Mengirimkan variabel tersebut ke view
    return view('admin.penandatangan', compact('penandatangan'));
}
    // Nanti kita akan tambahkan fungsi create, store, edit, update, destroy di sini
    // saat kita mulai mengkoneksikan ke database.
}