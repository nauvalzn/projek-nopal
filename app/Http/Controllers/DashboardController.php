<?php
namespace App\Http\Controllers;

use App\Models\Tanah;
use App\Models\Ruangan;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Bangunan;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalTanah' => Tanah::count(),
            'totalRuangan' => Ruangan::count(),
            'totalKategori' => Kategori::count(),
            'totalBarang' => Barang::count(),
            'totalBangunan' => Bangunan::count(),
            'recentActivities' => ActivityLog::latest()->take(10)->get(),
        ]);
    }
}
