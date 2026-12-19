<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\MutasiStok;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MutasiStokService
{
    public function create(array $data): MutasiStok
    {
        return DB::transaction(function () use ($data) {
            $barang = Barang::query()->lockForUpdate()->findOrFail($data['barang_id']);
            $jumlah = $this->toMilli((string) $data['jumlah']);
            $this->applyDelta($barang, $data['jenis'] === 'masuk' ? $jumlah : -$jumlah);

            return MutasiStok::create($this->normalized($data, $jumlah));
        });
    }

    public function update(MutasiStok $mutasiStok, array $data): MutasiStok
    {
        return DB::transaction(function () use ($mutasiStok, $data) {
            $mutasiStok = MutasiStok::query()->lockForUpdate()->findOrFail($mutasiStok->id);
            $barangIds = collect([$mutasiStok->barang_id, (int) $data['barang_id']])->unique()->sort()->all();
            $barangs = Barang::query()->whereIn('id', $barangIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $barangLama = $barangs->get($mutasiStok->barang_id);
            $barangBaru = $barangs->get((int) $data['barang_id']);
            $jumlahLama = $this->toMilli((string) $mutasiStok->jumlah);
            $jumlahBaru = $this->toMilli((string) $data['jumlah']);

            $this->applyDelta($barangLama, $mutasiStok->jenis === 'masuk' ? -$jumlahLama : $jumlahLama);
            $this->applyDelta($barangBaru, $data['jenis'] === 'masuk' ? $jumlahBaru : -$jumlahBaru);
            $mutasiStok->update($this->normalized($data, $jumlahBaru));

            return $mutasiStok;
        });
    }

    public function delete(MutasiStok $mutasiStok): void
    {
        DB::transaction(function () use ($mutasiStok) {
            $mutasiStok = MutasiStok::query()->lockForUpdate()->findOrFail($mutasiStok->id);
            $barang = Barang::query()->lockForUpdate()->findOrFail($mutasiStok->barang_id);
            $jumlah = $this->toMilli((string) $mutasiStok->jumlah);

            $this->applyDelta($barang, $mutasiStok->jenis === 'masuk' ? -$jumlah : $jumlah);
            $mutasiStok->delete();
        });
    }

    private function applyDelta(Barang $barang, int $delta): void
    {
        $stokBaru = $this->toMilli((string) $barang->stok) + $delta;
        if ($stokBaru < 0) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok {$barang->nama} tidak cukup untuk transaksi ini.",
            ]);
        }

        $barang->update(['stok' => $this->fromMilli($stokBaru)]);
    }

    private function normalized(array $data, int $jumlah): array
    {
        return [
            'barang_id' => (int) $data['barang_id'],
            'jenis' => $data['jenis'],
            'jumlah' => $this->fromMilli($jumlah),
            'tanggal' => $data['tanggal'],
            'catatan' => $data['catatan'] ?? null,
        ];
    }

    private function toMilli(string $value): int
    {
        return (int) round((float) $value * 1000);
    }

    private function fromMilli(int $value): string
    {
        return number_format($value / 1000, 3, '.', '');
    }
}
