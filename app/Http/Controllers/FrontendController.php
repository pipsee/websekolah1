<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Organisasi;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    private const JURUSAN = [
        'akuntansi' => [
            'nama' => 'Akuntansi',
            'gambar' => 'AKUTANSI.jpg',
            'deskripsi' => 'Program Akuntansi membekali siswa dengan kemampuan mencatat dan mengelompokkan transaksi, mengelola dokumen keuangan, serta menyusun laporan keuangan. Siswa juga berlatih menggunakan alat digital untuk mengolah data secara teliti dan bertanggung jawab.',
            'kompetensi' => [
                'Pencatatan transaksi dan pengarsipan dokumen',
                'Pengolahan data keuangan dan penyusunan laporan',
                'Penggunaan spreadsheet dan aplikasi akuntansi',
                'Ketelitian, etika, dan tanggung jawab dalam mengelola data',
            ],
        ],
        'mplb' => [
            'nama' => 'Manajemen Perkantoran dan Layanan Bisnis (MPLB)',
            'gambar' => 'MPLB.jpg',
            'deskripsi' => 'MPLB mempelajari pengelolaan administrasi perkantoran dan layanan bisnis. Siswa berlatih mengatur dokumen, menangani komunikasi dan korespondensi, menggunakan teknologi perkantoran, serta memberikan layanan yang profesional.',
            'kompetensi' => [
                'Pengelolaan dokumen, arsip, dan agenda kerja',
                'Korespondensi dan komunikasi bisnis',
                'Penggunaan aplikasi dan peralatan perkantoran',
                'Pelayanan pelanggan dan tata kelola administrasi',
            ],
        ],
        'pemasaran' => [
            'nama' => 'Pemasaran (PM)',
            'gambar' => 'PM.jpg',
            'deskripsi' => 'Program Pemasaran mengenalkan cara memahami kebutuhan pelanggan dan menawarkan produk atau jasa dengan tepat. Siswa belajar merencanakan promosi, melayani pelanggan, mengelola penjualan, dan memanfaatkan media digital untuk kegiatan pemasaran.',
            'kompetensi' => [
                'Riset sederhana tentang pelanggan dan produk',
                'Strategi promosi dan pemasaran digital',
                'Komunikasi, pelayanan, dan penjualan',
                'Pengelolaan usaha dan hubungan pelanggan',
            ],
        ],
        'dpb' => [
            'nama' => 'Desain Pemodelan Busana (DPB)',
            'gambar' => 'DPB.jpg',
            'deskripsi' => 'DPB mengembangkan kreativitas siswa dalam merancang dan membuat busana. Proses belajar mencakup pengembangan ide desain, pemilihan bahan, pembuatan pola, teknik menjahit, hingga penyelesaian produk busana.',
            'kompetensi' => [
                'Pengembangan konsep dan ilustrasi desain busana',
                'Pengenalan bahan tekstil dan pemilihan material',
                'Pembuatan pola dan teknik menjahit',
                'Penyelesaian serta presentasi produk busana',
            ],
        ],
        'rpl' => [
            'nama' => 'Rekayasa Perangkat Lunak (RPL)',
            'gambar' => 'RPL.jpg',
            'deskripsi' => 'RPL berfokus pada proses merancang, membangun, dan memelihara perangkat lunak. Siswa mempelajari dasar pemrograman, pengembangan aplikasi dan web, pengelolaan basis data, serta pengujian program.',
            'kompetensi' => [
                'Logika dan dasar-dasar pemrograman',
                'Pengembangan aplikasi web dan perangkat lunak',
                'Perancangan serta pengelolaan basis data',
                'Pengujian, pemecahan masalah, dan kerja tim',
            ],
        ],
        'dpib' => [
            'nama' => 'Desain Pemodelan Informasi Bangunan (DPIB)',
            'gambar' => 'DPIB.jpg',
            'deskripsi' => 'DPIB mempelajari cara membaca, menyusun, dan mengembangkan gambar teknis bangunan. Siswa berlatih memahami ukuran dan ruang, membuat gambar rancangan, serta menggunakan perangkat digital untuk menyajikan informasi bangunan.',
            'kompetensi' => [
                'Membaca dan membuat gambar teknik bangunan',
                'Pengukuran dan pemahaman dasar konstruksi',
                'Pembuatan model dan visualisasi rancangan',
                'Penyajian dokumen informasi bangunan',
            ],
        ],
        'kuliner' => [
            'nama' => 'Kuliner',
            'gambar' => 'KULINER.jpg',
            'deskripsi' => 'Program Kuliner mengajarkan pengolahan makanan dari persiapan bahan hingga penyajian. Siswa berlatih teknik memasak, menjaga kebersihan dan keamanan pangan, menyusun menu, serta mengelola kegiatan dapur.',
            'kompetensi' => [
                'Persiapan bahan dan teknik pengolahan makanan',
                'Kebersihan, sanitasi, dan keamanan pangan',
                'Penyusunan menu dan penyajian hidangan',
                'Kerja sama dan pengelolaan operasional dapur',
            ],
        ],
        'perhotelan' => [
            'nama' => 'Perhotelan',
            'gambar' => 'PERHOTELAN.jpg',
            'deskripsi' => 'Perhotelan mempersiapkan siswa untuk memahami operasional layanan akomodasi dan keramahtamahan. Pembelajaran menekankan komunikasi, pelayanan tamu, pengelolaan area dan kamar, serta sikap profesional dalam industri jasa.',
            'kompetensi' => [
                'Pelayanan dan komunikasi dengan tamu',
                'Dasar operasional kantor depan',
                'Penataan kamar dan area pelayanan',
                'Kerja tim dan sikap profesional di industri jasa',
            ],
        ],
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galeris = Galeri::with('details')->latest()->take(3)->get();
        $organisasi = Organisasi::allForPublicPage();

        return view('welcome', compact('galeris', 'organisasi'));
    }

    public function jurusan(string $slug)
    {
        abort_unless(isset(self::JURUSAN[$slug]), 404);

        return view('frontend.jurusan.show', [
            'jurusan' => self::JURUSAN[$slug],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
