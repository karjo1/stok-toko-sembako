@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')
    <section class="card">
        <div class="section-title"><h1>Laporan stok</h1></div>
        <form method="GET" action="{{ route('laporan.index') }}" class="stack-form">
            <div class="form-grid">
                <div><label for="dari">Tanggal dari</label><input id="dari" type="date" name="dari" value="{{ $dari }}"></div>
                <div><label for="sampai">Sampai tanggal</label><input id="sampai" type="date" name="sampai" value="{{ $sampai }}"></div>
            </div>
            <div class="button-row">
                <button class="button button-primary" type="submit">Terapkan filter</button>
                <a class="button button-secondary" href="{{ route('laporan.pdf', request()->query()) }}">Unduh PDF</a>
                <a class="button button-secondary" href="{{ route('laporan.index') }}">Semua tanggal</a>
            </div>
        </form>
    </section>

    <section class="stats-grid stats-grid-two">
        <article class="stat-card stat-in"><span>Total stok masuk pada periode</span><strong>{{ number_format($totalMasuk, 3, ',', '.') }}</strong><small>akumulasi jumlah barang</small></article>
        <article class="stat-card stat-out"><span>Total stok keluar pada periode</span><strong>{{ number_format($totalKeluar, 3, ',', '.') }}</strong><small>akumulasi jumlah barang</small></article>
    </section>

    <section class="card">
        <div class="section-title"><h2>Rekap per barang</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>KODE</th><th>NAMA BARANG</th><th class="text-right">MASUK</th><th class="text-right">KELUAR</th><th class="text-right">STOK SAAT INI</th><th>SATUAN</th></tr></thead>
                <tbody>
                @forelse ($rekapBarang as $baris)
                    <tr><td>{{ $baris['kode'] }}</td><td>{{ $baris['nama'] }}</td><td class="text-right">{{ number_format($baris['masuk'], 3, ',', '.') }}</td><td class="text-right">{{ number_format($baris['keluar'], 3, ',', '.') }}</td><td class="text-right">{{ number_format($baris['stok'], 3, ',', '.') }}</td><td>{{ $baris['satuan'] }}</td></tr>
                @empty
                    <tr><td colspan="6" class="empty-cell">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="section-title"><h2>Rincian transaksi</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>TANGGAL</th><th>BARANG</th><th>JENIS</th><th class="text-right">JUMLAH</th><th>CATATAN</th></tr></thead>
                <tbody>
                @forelse ($riwayat as $item)
                    <tr><td>{{ $item->tanggal->format('d-m-Y') }}</td><td>{{ $item->barang->nama }}</td><td>{{ ucfirst($item->jenis) }}</td><td class="text-right">{{ number_format((float) $item->jumlah, 3, ',', '.') }} {{ $item->barang->satuan }}</td><td>{{ $item->catatan ?: '—' }}</td></tr>
                @empty
                    <tr><td colspan="5" class="empty-cell">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
