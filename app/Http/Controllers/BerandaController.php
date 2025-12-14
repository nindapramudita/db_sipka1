<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Laporan;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function berandaBackend()
    {
        // --------------------------
        // DATA CHART BULANAN
        // --------------------------

        $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $jumlahLaporan = [];

        foreach (range(1,12) as $b) {
            $jumlahLaporan[] = Laporan::whereMonth('created_at', $b)->count();
        }

        // --------------------------
        // DATA CHART STATUS
        // --------------------------

        $statusBaru     = Laporan::where('status_laporan', 'baru')->count();
        $statusProses   = Laporan::where('status_laporan', 'diproses')->count();
        $statusSelesai  = Laporan::where('status_laporan', 'selesai')->count();

        // --------------------------
        // RETURN KE VIEW
        // --------------------------

        return view('backend.v_beranda.index', [
                        'judul'=> 'Dashboard Admin',

            // Statistik User
            'total_user'        => User::count(),

            // Statistik Laporan
            'total_laporan'     => Laporan::count(),
            'laporan_baru'      => $statusBaru,
            'laporan_proses'    => $statusProses,
            'laporan_selesai'   => $statusSelesai,

            // Laporan terbaru
            'laporan_terbaru'   => Laporan::latest()->take(5)->get(),

            // DATA CHART BULAN
            'bulan'             => $bulan,
            'jumlahLaporan'     => $jumlahLaporan,

            // DATA CHART STATUS
            'statusBaru'        => $statusBaru,
            'statusProses'      => $statusProses,
            'statusSelesai'     => $statusSelesai,
        ]);
    }
}



