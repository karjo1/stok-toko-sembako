@extends('layouts.app')

@section('title', $barang->exists ? 'Ubah Barang' : 'Tambah Barang')

@section('content')
    <section class="card">
        <div class="section-title"><h1>{{ $barang->exists ? 'Ubah data barang' : 'Tambah barang' }}</h1></div>
        <form method="POST" action="{{ $action }}" class="stack-form">
            @csrf
            @if ($barang->exists) @method('PUT') @endif
            <div class="form-grid">
                <div><label for="kode">Kode barang / SKU</label><input id="kode" name="kode" value="{{ old('kode', $barang->kode) }}" maxlength="40" required></div>
                <div><label for="nama">Nama barang</label><input id="nama" name="nama" value="{{ old('nama', $barang->nama) }}" maxlength="255" required></div>
                <div><label for="kategori">Kategori</label><input id="kategori" name="kategori" value="{{ old('kategori', $barang->kategori) }}" placeholder="Contoh: Beras, Minyak, Gula" maxlength="100" required></div>
                <div><label for="satuan">Satuan</label><input id="satuan" name="satuan" value="{{ old('satuan', $barang->satuan ?: 'pcs') }}" placeholder="pcs, kg, liter" maxlength="30" required></div>
                @unless ($barang->exists)
                    <div><label for="stok_awal">Stok awal</label><input id="stok_awal" type="number" step="0.001" min="0" name="stok_awal" value="{{ old('stok_awal', '0') }}" required></div>
                @endunless
                <div><label for="stok_minimum">Batas minimum stok</label><input id="stok_minimum" type="number" step="0.001" min="0" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum ?: '0') }}" required></div>
                <div><label for="harga_beli">Harga beli (Rp)</label><input id="harga_beli" type="number" step="0.01" min="0" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli ?: '0') }}" required></div>
                <div><label for="harga_jual">Harga jual (Rp)</label><input id="harga_jual" type="number" step="0.01" min="0" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual ?: '0') }}" required></div>
            </div>
            @if ($barang->exists)
                <p class="notice notice-warning">Stok saat ini {{ number_format((float) $barang->stok, 3, ',', '.') }} {{ $barang->satuan }}. Catat perubahan stok melalui menu Stok Masuk/Keluar agar riwayat tetap akurat.</p>
            @endif
            <div class="button-row">
                <a class="button button-secondary" href="{{ route('barang.index') }}">Kembali</a>
                <button class="button button-primary" type="submit">{{ $barang->exists ? 'Simpan perubahan' : 'Simpan barang' }}</button>
            </div>
        </form>
    </section>
@endsection
