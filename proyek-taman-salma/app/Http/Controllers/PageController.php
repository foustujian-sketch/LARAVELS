<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fasilitas; // Sesuai file FasilitasModel.php kamu
use App\Models\Gazebo;    // Sesuai file GazebroModel.php kamu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    /**
     * Halaman Beranda
     */
    public function index()
    {
        $galeri = DB::table('dokumentasi')
            ->join('fasilitas', 'fasilitas.id', '=', 'dokumentasi.fasilitas_id')
            ->whereNotNull('dokumentasi.gambar')
            ->where('dokumentasi.gambar', '<>', '')
            ->pluck('dokumentasi.gambar')
            ->toArray();

        return view('pages.index', [
            'galeri_fasilitas' => !empty($galeri) ? $galeri : ['assets/hero.png']
        ]);
    }

    /**
     * Halaman Dashboard Admin
     */
    public function dashboard()
    {
    // 1. Hitung Total Fasilitas
        $total_fasilitas = DB::table('fasilitas')->count();

    // 2. Hitung Total Gazebo
        $total_gazebo = DB::table('gazebos')->count();

    // 3. Hitung Booking Hari Ini (Hati-hati di bagian ini)
    // Pastikan nama tabelnya 'bookings', kalau nama tabelmu beda silakan sesuaikan
        $booking_hari_ini = DB::table('bookings')
            ->whereDate('tanggal_kunjungan', date('Y-m-d'))
            ->count();

    // 4. Kirim ke View (Pastikan nama view sesuai dengan nama filemu)
        return view('admin.dashboard_admin', [
            'total_fasilitas'   => $total_fasilitas,
            'total_gazebo'      => $total_gazebo,
            'booking_hari_ini'  => $booking_hari_ini // Pastikan variabel ini sama dengan di atas
        ]);
    }
    /**
     * Halaman Status Gazebo
     */
    public function status_gazebo()
    {
        return view('admin.status_gazebo');
    }

    /**
     * Halaman Kelola Harga
     */
    public function kelola_harga()
    {
        return view('admin.kelola_harga');
    }

    /**
     * Halaman Kelola Fasilitas
     */
    public function kelola_fasilitas()
    {
        return view('admin.kelola_fasilitas');
    }

    /**
     * Halaman Informasi
     */
    public function informasi()
    {
        $data = [
            'fasilitas_utama' => DB::table('fasilitas as f')
                ->select('f.*', DB::raw('MIN(d.gambar) as gambar'))
                ->leftJoin('dokumentasi as d', 'f.id', '=', 'd.fasilitas_id')
                ->where('f.kategori', 'utama')
                ->groupBy('f.id')
                ->get(),
                
            'fasilitas_pendukung' => DB::table('fasilitas as f')
                ->select('f.*', DB::raw('MIN(d.gambar) as gambar'))
                ->leftJoin('dokumentasi as d', 'f.id', '=', 'd.fasilitas_id')
                ->where('f.kategori', 'pendukung')
                ->groupBy('f.id')
                ->get(),
        ];

        return view('pages.informasi', $data);
    }

    public function prosesLogin(Request $request)
    {
    // Validasi sederhana (nanti bisa kamu kembangkan dengan Auth)
        $username = $request->input('username');
        $password = $request->input('password');

    // Untuk tes sekarang, langsung lempar ke dashboard admin
        return redirect()->route('admin.dashboard');
    }
    /**
     * Halaman Fasilitas
     */
    public function fasilitas()
    {
        $data = [
            'fasilitas_utama' => DB::table('fasilitas as f')
                ->select('f.*', DB::raw('MIN(d.gambar) as gambar'))
                ->leftJoin('dokumentasi as d', 'f.id', '=', 'd.fasilitas_id')
                ->where('f.kategori', 'utama')
                ->groupBy('f.id')
                ->get(),
            
            'fasilitas_pendukung' => DB::table('fasilitas as f')
                ->select('f.*', DB::raw('MIN(d.gambar) as gambar'))
                ->leftJoin('dokumentasi as d', 'f.id', '=', 'd.fasilitas_id')
                ->where('f.kategori', 'pendukung')
                ->groupBy('f.id')
                ->get(),
        ];

        return view('pages.fasilitas', $data);
    }

    /**
     * Halaman Gazebo
     */
    public function gazebo()
    {
        $hari_ini = date('Y-m-d');
    
        $data = [
            'all_gazebos' => DB::table('gazebos')
                ->orderByRaw('CAST(nomor_gazebo AS UNSIGNED) ASC, nomor_gazebo ASC')
                ->get(),
            'booked_gazebos' => DB::table('bookings')
                ->where('tanggal_kunjungan', $hari_ini)
                ->where('status', 'terisi')
                ->pluck('gazebo_id') // Hanya mengambil kolom gazebo_id saja
                ->toArray()
     ];

        return view('pages.gazebo', $data);
    }
    public function logout(Request $request)
    {
        $request->session()->flush(); 
        return redirect()->route('login');
    }
    /**
     * Halaman Lainnya
     */
    public function pricelist() { return view('pages.pricelist'); }
    public function faq() { return view('pages.faq'); }
    public function login() { return view('pages.login'); }
}

