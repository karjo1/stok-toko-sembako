@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
    <section class="card search-card">
        <div class="section-title"><h1>Data Barang</h1></div>
        <form method="GET" action="{{ route('barang.index') }}" class="search-form">
            <div class="grow">
                <label for="q">Cari barang, kode, atau kategori</label>
                <input id="q" name="q" value="{{ $search }}" placeholder="Contoh: beras">
            </div>
            <button class="button button-primary" type="submit">Cari</button>
            @if ($search !== '') <a class="button button-secondary" href="{{ route('barang.index') }}">Reset</a> @endif
            <a class="button button-primary" href="{{ route('barang.create') }}">+ Tambah barang</a>
        </form>
        <p class="muted small">{{ number_format($jumlahBarang) }} jenis barang terdaftar</p>
    </section>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>KODE</th><th>NAMA BARANG</th><th>KATEGORI</th><th class="text-right">STOK</th><th>SATUAN</th><th class="text-right">HARGA JUAL</th><th>STATUS</th><th class="actions-heading">AKSI</th></tr></thead>
                <tbody>
                @forelse ($barangs as $barang)
                    <tr>
                        <td>{{ $barang->kode }}</td><td><strong>{{ $barang->nama }}</strong></td><td>{{ $barang->kategori }}</td>
                        <td class="text-right">{{ number_format((float) $barang->stok, 3, ',', '.') }}<small class="muted"> / min {{ number_format((float) $barang->stok_minimum, 3, ',', '.') }}</small></td>
                        <td>{{ $barang->satuan }}</td><td class="text-right">Rp{{ number_format((float) $barang->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            @if ((float) $barang->stok <= 0)
                                <span class="badge badge-danger">Habis</span>
                            @elseif ((float) $barang->stok <= (float) $barang->stok_minimum)
                                <span class="badge badge-warning">Menipis</span>
                            @else
                                <span class="badge badge-success">Aman</span>
                            @endif
                        </td>
                        <td><div class="inline-actions"><a class="button button-small button-edit" href="{{ route('barang.edit', $barang) }}">Ubah</a>
                            <form method="POST" action="{{ route('barang.destroy', $barang) }}" data-confirm="Hapus barang ini beserta semua riwayat stoknya?">@csrf @method('DELETE')<button class="button button-small button-delete" type="submit">Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty-cell">Belum ada barang. Tambahkan barang pertama Anda.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $barangs->links() }}</div>
    </section>
@endsection
