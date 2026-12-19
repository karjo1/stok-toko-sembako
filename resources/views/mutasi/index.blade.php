@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')
    <section class="card">
        <div class="section-title"><h1>Catat stok masuk atau keluar</h1></div>
        @if ($barangs->isEmpty())
            <div class="notice notice-warning">Tambahkan barang terlebih dahulu sebelum mencatat transaksi.</div>
            <a class="button button-primary" href="{{ route('barang.create') }}">+ Tambah barang</a>
        @else
            <form method="POST" action="{{ route('mutasi.store') }}" class="stack-form">
                @csrf
                <div class="form-grid">
                    <div><label for="barang_id">Barang</label><select id="barang_id" name="barang_id" required><option value="">Pilih barang</option>@foreach ($barangs as $barang)<option value="{{ $barang->id }}" @selected(old('barang_id') == $barang->id)>{{ $barang->nama }} — stok {{ number_format((float) $barang->stok, 3, ',', '.') }} {{ $barang->satuan }}</option>@endforeach</select></div>
                    <div><label for="jenis">Jenis transaksi</label><select id="jenis" name="jenis" required><option value="masuk" @selected(old('jenis') === 'masuk')>Stok masuk</option><option value="keluar" @selected(old('jenis') === 'keluar')>Stok keluar</option></select></div>
                    <div><label for="jumlah">Jumlah</label><input id="jumlah" type="number" step="0.001" min="0.001" name="jumlah" value="{{ old('jumlah') }}" required></div>
                    <div><label for="tanggal">Tanggal</label><input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" required></div>
                    <div class="full-width"><label for="catatan">Catatan (opsional)</label><input id="catatan" name="catatan" value="{{ old('catatan') }}" maxlength="255" placeholder="Contoh: pembelian dari pemasok"></div>
                </div>
                <div><button class="button button-primary" type="submit">Simpan transaksi</button></div>
            </form>
        @endif
    </section>

    <section class="card">
        <div class="section-title section-title-inline"><h2>Riwayat transaksi</h2>
            <form method="GET" action="{{ route('mutasi.index') }}" class="filter-inline"><select name="jenis" aria-label="Filter jenis transaksi"><option value="">Semua transaksi</option><option value="masuk" @selected($jenisFilter === 'masuk')>Stok masuk</option><option value="keluar" @selected($jenisFilter === 'keluar')>Stok keluar</option></select><button class="button button-secondary button-small" type="submit">Filter</button></form>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>TANGGAL</th><th>KODE</th><th>NAMA BARANG</th><th>JENIS</th><th class="text-right">JUMLAH</th><th>CATATAN</th><th class="actions-heading">AKSI</th></tr></thead>
                <tbody>
                @forelse ($mutasi as $item)
                    <tr><td>{{ $item->tanggal->format('d-m-Y') }}</td><td>{{ $item->barang->kode }}</td><td>{{ $item->barang->nama }}</td><td><span class="badge {{ $item->jenis === 'masuk' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($item->jenis) }}</span></td><td class="text-right">{{ number_format((float) $item->jumlah, 3, ',', '.') }} {{ $item->barang->satuan }}</td><td>{{ $item->catatan ?: '—' }}</td>
                        <td><div class="inline-actions"><a class="button button-small button-edit" href="{{ route('mutasi.edit', $item) }}">Ubah</a><form method="POST" action="{{ route('mutasi.destroy', $item) }}" data-confirm="Hapus transaksi ini? Stok barang akan disesuaikan kembali.">@csrf @method('DELETE')<button class="button button-small button-delete" type="submit">Hapus</button></form></div></td></tr>
                @empty
                    <tr><td colspan="7" class="empty-cell">Belum ada transaksi pada filter ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $mutasi->links() }}</div>
    </section>
@endsection
