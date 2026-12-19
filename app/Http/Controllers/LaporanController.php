<?php

namespace App\Http\Controllers;

use App\Models\MutasiStok;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        return view('laporan.index', $this->reportData($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->reportData($request);
        $pdf = Pdf::loadView('laporan.pdf', $data)->setPaper('a4', 'landscape');
        $tanggal = $data['sampai'] ?: today()->toDateString();

        return $pdf->download("laporan-stok-{$tanggal}.pdf");
    }

    private function reportData(Request $request): array
    {
        $filters = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);
        $query = MutasiStok::with('barang')->orderBy('tanggal')->orderBy('id');

        if (! empty($filters['dari'])) {
            $query->whereDate('tanggal', '>=', $filters['dari']);
        }
        if (! empty($filters['sampai'])) {
            $query->whereDate('tanggal', '<=', $filters['sampai']);
        }

        $mutasi = $query->get();
        $rekapBarang = $mutasi->groupBy('barang_id')->map(function (Collection $items) {
            $barang = $items->first()->barang;

            return [
                'nama' => $barang->nama,
                'kode' => $barang->kode,
                'satuan' => $barang->satuan,
                'masuk' => $items->where('jenis', 'masuk')->sum(fn (MutasiStok $item) => (float) $item->jumlah),
                'keluar' => $items->where('jenis', 'keluar')->sum(fn (MutasiStok $item) => (float) $item->jumlah),
                'stok' => (float) $barang->stok,
            ];
        })->sortBy('nama')->values();

        return [
            'dari' => $filters['dari'] ?? '',
            'sampai' => $filters['sampai'] ?? '',
            'rekapBarang' => $rekapBarang,
            'riwayat' => $mutasi,
            'totalMasuk' => $mutasi->where('jenis', 'masuk')->sum(fn (MutasiStok $item) => (float) $item->jumlah),
            'totalKeluar' => $mutasi->where('jenis', 'keluar')->sum(fn (MutasiStok $item) => (float) $item->jumlah),
        ];
    }
}
