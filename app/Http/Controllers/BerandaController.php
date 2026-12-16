<?php

namespace App\\Http\\Controllers;

use App\\Models\\Pengaturan;
use Illuminate\\View\\View;

class BerandaController extends Controller
{
    /**
     * Tampilkan halaman publik UMKM tanpa mewajibkan pengunjung login.
     */
    public function index(): View
    {
        return view('beranda', [
            'namaUsaha' => Pengaturan::ambil('nama_usaha', 'SIMIAN ART DIGITAL PRINTING'),
            'telepon' => Pengaturan::ambil('telepon_usaha'),
            'alamat' => Pengaturan::ambil('alamat_usaha', 'Informasi alamat belum tersedia.'),
        ]);
    }

    /**
     * Tampilkan profil publik usaha.
     */
    public function profil(): View
    {
        return view('profil');
    }
}
