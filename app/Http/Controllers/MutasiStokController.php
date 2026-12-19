<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
use App\Services\MutasiStokService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MutasiStokController extends Controller
{
    public function index(Request $request): View
    {
        $query = MutasiStok::with('barang')->latest('tanggal')->latest('id');
        if ($request->query('jenis') && in_array($request->query('jenis'), ['masuk', 'keluar'], true)) {
            $query->where('jenis', $request->query('jenis'));
        }

        return view('mutasi.index', [
            'barangs' => Barang::orderBy('nama')->get(),
            'mutasi' => $query->paginate(15)->withQueryString(),
            'formMutasi' => new MutasiStok(['tanggal' => today()]),
            'jenisFilter' => $request->query('jenis', ''),
        ]);
    }

    public function store(Request $request, MutasiStokService $service): RedirectResponse
    {
        $service->create($this->validatedData($request));

        return redirect()->route('mutasi.index')->with('success', 'Transaksi stok berhasil disimpan.');
    }

    public function edit(MutasiStok $mutasiStok): View
    {
        return view('mutasi.edit', [
            'mutasiStok' => $mutasiStok->load('barang'),
            'barangs' => Barang::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, MutasiStok $mutasiStok, MutasiStokService $service): RedirectResponse
    {
        $service->update($mutasiStok, $this->validatedData($request));

        return redirect()->route('mutasi.index')->with('success', 'Transaksi stok berhasil diperbarui.');
    }

    public function destroy(MutasiStok $mutasiStok, MutasiStokService $service): RedirectResponse
    {
        $service->delete($mutasiStok);

        return redirect()->route('mutasi.index')->with('success', 'Transaksi stok berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'barang_id' => ['required', 'exists:barangs,id'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['required', 'numeric', 'decimal:0,3', 'gt:0', 'max:999999999.999'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
