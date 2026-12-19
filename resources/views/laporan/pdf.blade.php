<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #23352c; font-size: 10px; }
        h1 { margin: 0 0 5px; color: #17613e; font-size: 20px; }
        p { margin: 0 0 14px; color: #607367; }
        h2 { margin: 18px 0 8px; color: #17613e; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 8px; color: #fff; background: #17613e; text-align: left; }
        td { padding: 7px 8px; border-bottom: 1px solid #dce8df; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Stok Toko Sembako</h1>
    <p>Periode: {{ $dari ?: 'awal' }} s.d. {{ $sampai ?: 'sekarang' }} · Dicetak {{ now()->format('d-m-Y H:i') }}</p>
    <h2>Rekap per barang</h2>
    <table>
        <thead><tr><th>Kode</th><th>Nama barang</th><th class="right">Masuk</th><th class="right">Keluar</th><th class="right">Stok saat ini</th><th>Satuan</th></tr></thead>
        <tbody>
        @forelse ($rekapBarang as $baris)
            <tr><td>{{ $baris['kode'] }}</td><td>{{ $baris['nama'] }}</td><td class="right">{{ number_format($baris['masuk'], 3, ',', '.') }}</td><td class="right">{{ number_format($baris['keluar'], 3, ',', '.') }}</td><td class="right">{{ number_format($baris['stok'], 3, ',', '.') }}</td><td>{{ $baris['satuan'] }}</td></tr>
        @empty
            <tr><td colspan="6">Tidak ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
    <h2>Rincian transaksi</h2>
    <table>
        <thead><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th class="right">Jumlah</th><th>Catatan</th></tr></thead>
        <tbody>
        @forelse ($riwayat as $item)
            <tr><td>{{ $item->tanggal->format('d-m-Y') }}</td><td>{{ $item->barang->nama }}</td><td>{{ ucfirst($item->jenis) }}</td><td class="right">{{ number_format((float) $item->jumlah, 3, ',', '.') }} {{ $item->barang->satuan }}</td><td>{{ $item->catatan ?: '—' }}</td></tr>
        @empty
            <tr><td colspan="5">Tidak ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
