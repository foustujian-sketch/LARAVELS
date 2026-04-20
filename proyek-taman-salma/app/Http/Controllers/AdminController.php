<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        // Opsional: Tambahkan middleware auth agar hanya admin yang bisa akses
        // $this->middleware('auth'); 
    }

    public function dashboard()
    {
        $data = [
            'total_gazebo' => DB::table('gazebos')->count(),
            'gazebo_terisi' => DB::table('bookings')->where('tanggal_kunjungan', date('Y-m-d'))->count(),
            'jadwal' => DB::table('bookings')->where('tanggal_kunjungan', date('Y-m-d'))->get(),
        ];

        return view('admin.dashboard', $data);
    }

    public function status_gazebo()
    {
        $data = [
            'gazebos' => DB::table('gazebos')->get()
        ];
        return view('admin.status_gazebo', $data);
    }
}