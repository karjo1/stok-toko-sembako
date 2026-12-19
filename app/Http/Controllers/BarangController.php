<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $query = Barang::query()->orderBy('nama');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        return view('barang.index', [
            'barangs' => $query->paginate(15)->withQueryString(),
            'jumlahBarang' => Barang::count(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('barang.form', [
            'barang' => new Barang,
            'action' => route('barang.store'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $stokAwal = $this->decimal((string) ($data['stok_awal'] ?? '0'), 3);

        DB::transaction(function () use ($data, $stokAwal) {
            $barang = Barang::create([
                'kode' => strtoupper($data['kode']),
                'nama' => $data['nama'],
                'kategori' => $data['kategori'],
                'satuan' => $data['satuan'],
                'stok' => $stokAwal,
                'stok_minimum' => $this->decimal((string) $data['stok_minimum'], 3),
                'harga_beli' => $data['harga_beli'],
                'harga_jual' => $data['harga_jual'],
            ]);

            if ((float) $stokAwal > 0) {
                MutasiStok::create([
                    'barang_id' => $barang->id,
                    'jenis' => 'masuk',
                    'jumlah' => $stokAwal,
                    'tanggal' => today(),
                    'catatan' => 'Stok awal',
                ]);
            }
        });

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang): View
    {
        return view('barang.form', [
            'barang' => $barang,
            'action' => route('barang.update', $barang),
        ]);
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $data = $this->validatedData($request, $barang);
        $barang->update([
            'kode' => strtoupper($data['kode']),
            'nama' => $data['nama'],
            'kategori' => $data['kategori'],
            'satuan' => $data['satuan'],
            'stok_minimum' => $this->decimal((string) $data['stok_minimum'], 3),
            'harga_beli' => $data['harga_beli'],
            'harga_jual' => $data['harga_jual'],
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang dan riwayat stoknya berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Barang $barang = null): array
    {
        $uniqueCode = Rule::unique('barangs', 'kode');
        if ($barang !== null) {
            $uniqueCode->ignore($barang->id);
        }

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:40', $uniqueCode],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok_minimum' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:999999999.999'],
            'harga_beli' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999.99'],
            'harga_jual' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999.99'],
            'stok_awal' => [$barang ? 'nullable' : 'required', 'numeric', 'decimal:0,3', 'min:0', 'max:999999999.999'],
        ]);

        return $data;
    }

    private function decimal(string $value, int $places): string
    {
        return number_format((float) $value, $places, '.', '');
    }
}
