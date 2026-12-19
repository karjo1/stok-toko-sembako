<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'jumlahBarang' => Barang::count(),
            'stokMenipis' => Barang::whereColumn('stok', '<=', 'stok_minimum')->count(),
            'stokHabis' => Barang::where('stok', '<=', 0)->count(),
            'transaksiBulanIni' => MutasiStok::whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->count(),
            'barangMenipis' => Barang::whereColumn('stok', '<=', 'stok_minimum')
                ->orderBy('nama')
                ->get(),
            'mutasiTerbaru' => MutasiStok::with('barang')->latest('tanggal')->latest('id')->limit(8)->get(),
        ]);
    }
}
