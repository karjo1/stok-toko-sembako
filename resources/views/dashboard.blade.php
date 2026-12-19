@extends('layouts.app')

@section('title', 'Ringkasan')

@section('content')
    <section class="page-heading">
        <div><p class="eyebrow">DASHBOARD</p><h1>Ringkasan Toko</h1><p class="muted">Pantau persediaan dan transaksi sembako.</p></div>
        <a class="button button-primary" href="{{ route('mutasi.index') }}">+ Catat stok</a>
    </section>

    <section class="stats-grid">
        <article class="stat-card"><span>Jenis barang</span><strong>{{ number_format($jumlahBarang) }}</strong><small>barang terdaftar</small></article>
        <article class="stat-card"><span>Stok menipis</span><strong>{{ number_format($stokMenipis) }}</strong><small>di bawah batas minimum</small></article>
        <article class="stat-card"><span>Stok habis</span><strong>{{ number_format($stokHabis) }}</strong><small>perlu segera diisi</small></article>
        <article class="stat-card"><span>Transaksi bulan ini</span><strong>{{ number_format($transaksiBulanIni) }}</strong><small>stok masuk dan keluar</small></article>
    </section>

    <section class="card">
        <div class="section-title"><h2>Perlu restok</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>KODE</th><th>NAMA BARANG</th><th>KATEGORI</th><th class="text-right">STOK</th><th class="text-right">BATAS MINIMUM</th><th>SATUAN</th></tr></thead>
                <tbody>
                @forelse ($barangMenipis as $barang)
                    <tr><td>{{ $barang->kode }}</td><td>{{ $barang->nama }}</td><td>{{ $barang->kategori }}</td><td class="text-right">{{ number_format((float) $barang->stok, 3, ',', '.') }}</td><td class="text-right">{{ number_format((float) $barang->stok_minimum, 3, ',', '.') }}</td><td>{{ $barang->satuan }}</td></tr>
                @empty
                    <tr><td colspan="6" class="empty-cell">Semua stok berada di atas batas minimum.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="section-title"><h2>Transaksi terbaru</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>TANGGAL</th><th>BARANG</th><th>JENIS</th><th class="text-right">JUMLAH</th><th>CATATAN</th></tr></thead>
                <tbody>
                @forelse ($mutasiTerbaru as $item)
                    <tr><td>{{ $item->tanggal->format('d-m-Y') }}</td><td>{{ $item->barang->nama }}</td><td><span class="badge {{ $item->jenis === 'masuk' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($item->jenis) }}</span></td><td class="text-right">{{ number_format((float) $item->jumlah, 3, ',', '.') }} {{ $item->barang->satuan }}</td><td>{{ $item->catatan ?: '—' }}</td></tr>
                @empty
                    <tr><td colspan="5" class="empty-cell">Belum ada transaksi stok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
