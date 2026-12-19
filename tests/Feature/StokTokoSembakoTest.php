<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StokTokoSembakoTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_pages_require_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('Stok Sembako');
    }

    public function test_admin_can_log_in_and_log_out(): void
    {
        $user = $this->admin();

        $this->post(route('login.store'), ['username' => 'admin', 'password' => 'secret123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_add_barang_with_initial_stock(): void
    {
        $this->actingAs($this->admin())->post(route('barang.store'), [
            'kode' => 'brg-10',
            'nama' => 'Beras Uji',
            'kategori' => 'Beras',
            'satuan' => 'Kg',
            'stok_awal' => '12.500',
            'stok_minimum' => '2',
            'harga_beli' => '12000',
            'harga_jual' => '14000',
        ])->assertRedirect(route('barang.index'));

        $barang = Barang::where('kode', 'BRG-10')->firstOrFail();
        $this->assertSame('12.500', $barang->stok);
        $this->assertDatabaseHas('mutasi_stoks', [
            'barang_id' => $barang->id,
            'jenis' => 'masuk',
            'jumlah' => '12.500',
            'catatan' => 'Stok awal',
        ]);
    }

    public function test_stock_movements_update_stock_and_reject_overselling(): void
    {
        $barang = $this->barang(['stok' => '10.000']);
        $this->actingAs($this->admin())->post(route('mutasi.store'), [
            'barang_id' => $barang->id,
            'jenis' => 'keluar',
            'jumlah' => '3.500',
            'tanggal' => '2026-12-19',
        ])->assertRedirect(route('mutasi.index'));

        $this->assertSame('6.500', $barang->fresh()->stok);

        $this->post(route('mutasi.store'), [
            'barang_id' => $barang->id,
            'jenis' => 'keluar',
            'jumlah' => '7',
            'tanggal' => '2026-12-19',
        ])->assertSessionHasErrors('jumlah');

        $this->assertSame('6.500', $barang->fresh()->stok);
    }

    public function test_editing_and_deleting_a_movement_reverses_stock_correctly(): void
    {
        $barang = $this->barang(['stok' => '10.000']);
        $this->actingAs($this->admin())->post(route('mutasi.store'), [
            'barang_id' => $barang->id,
            'jenis' => 'keluar',
            'jumlah' => '4',
            'tanggal' => '2026-12-19',
        ]);
        $mutasi = MutasiStok::firstOrFail();

        $this->put(route('mutasi.update', $mutasi), [
            'barang_id' => $barang->id,
            'jenis' => 'keluar',
            'jumlah' => '2',
            'tanggal' => '2026-12-19',
            'catatan' => 'Koreksi',
        ])->assertRedirect(route('mutasi.index'));
        $this->assertSame('8.000', $barang->fresh()->stok);

        $this->delete(route('mutasi.destroy', $mutasi))->assertRedirect(route('mutasi.index'));
        $this->assertSame('10.000', $barang->fresh()->stok);
    }

    public function test_report_filters_transactions_and_downloads_pdf(): void
    {
        $barang = $this->barang(['stok' => '5.000']);
        MutasiStok::create([
            'barang_id' => $barang->id,
            'jenis' => 'masuk',
            'jumlah' => '5.000',
            'tanggal' => '2026-12-10',
            'catatan' => 'Stok awal',
        ]);
        MutasiStok::create([
            'barang_id' => $barang->id,
            'jenis' => 'keluar',
            'jumlah' => '1.000',
            'tanggal' => '2026-12-20',
            'catatan' => 'Penjualan',
        ]);

        $this->actingAs($this->admin())
            ->get(route('laporan.index', ['dari' => '2026-12-01', 'sampai' => '2026-12-15']))
            ->assertOk()
            ->assertSee('Beras Uji')
            ->assertSee('5,000')
            ->assertDontSee('Penjualan');

        $this->get(route('laporan.pdf', ['dari' => '2026-12-01', 'sampai' => '2026-12-15']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'username' => 'admin', 'password' => 'secret123']);
    }

    private function barang(array $overrides = []): Barang
    {
        return Barang::create(array_merge([
            'kode' => 'BRG-01',
            'nama' => 'Beras Uji',
            'kategori' => 'Beras',
            'satuan' => 'Kg',
            'stok' => '0.000',
            'stok_minimum' => '1.000',
            'harga_beli' => '10000',
            'harga_jual' => '12000',
        ], $overrides));
    }
}
