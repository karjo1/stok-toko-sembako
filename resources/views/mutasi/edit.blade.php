@extends('layouts.app')

@section('title', 'Ubah Transaksi Stok')

@section('content')
    <section class="card">
        <div class="section-title"><h1>Ubah transaksi stok</h1></div>
        <form method="POST" action="{{ route('mutasi.update', $mutasiStok) }}" class="stack-form">
            @csrf @method('PUT')
            <div class="form-grid">
                <div><label for="barang_id">Barang</label><select id="barang_id" name="barang_id" required>@foreach ($barangs as $barang)<option value="{{ $barang->id }}" @selected(old('barang_id', $mutasiStok->barang_id) == $barang->id)>{{ $barang->nama }} — stok {{ number_format((float) $barang->stok, 3, ',', '.') }} {{ $barang->satuan }}</option>@endforeach</select></div>
                <div><label for="jenis">Jenis transaksi</label><select id="jenis" name="jenis" required><option value="masuk" @selected(old('jenis', $mutasiStok->jenis) === 'masuk')>Stok masuk</option><option value="keluar" @selected(old('jenis', $mutasiStok->jenis) === 'keluar')>Stok keluar</option></select></div>
                <div><label for="jumlah">Jumlah</label><input id="jumlah" type="number" step="0.001" min="0.001" name="jumlah" value="{{ old('jumlah', $mutasiStok->jumlah) }}" required></div>
                <div><label for="tanggal">Tanggal</label><input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $mutasiStok->tanggal->toDateString()) }}" required></div>
                <div class="full-width"><label for="catatan">Catatan (opsional)</label><input id="catatan" name="catatan" value="{{ old('catatan', $mutasiStok->catatan) }}" maxlength="255"></div>
            </div>
            <p class="notice notice-warning">Mengubah transaksi akan menyesuaikan stok dan memperbarui riwayatnya.</p>
            <div class="button-row"><a class="button button-secondary" href="{{ route('mutasi.index') }}">Kembali</a><button class="button button-primary" type="submit">Simpan perubahan</button></div>
        </form>
    </section>
@endsection
