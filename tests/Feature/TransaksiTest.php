<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $barang;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'admin',
        ]);

        $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);
        $supplier = Supplier::create([
            'nama_supplier' => 'PT Maju',
            'alamat' => 'Jakarta',
            'telepon' => '021123456',
        ]);

        $this->barang = Barang::create([
            'nama_barang' => 'Laptop',
            'stok' => 10,
            'harga' => 10000000,
            'kategori_id' => $kategori->id,
            'supplier_id' => $supplier->id,
        ]);
    }

    public function test_transaksi_masuk_menambah_stok()
    {
        $response = $this->actingAs($this->user)->post(route('transaksi.store'), [
            'barang_id' => $this->barang->id,
            'jumlah' => 5,
            'tanggal_transaksi' => now()->format('Y-m-d'),
            'tipe' => 'masuk',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $this->assertEquals(15, $this->barang->fresh()->stok);
    }

    public function test_transaksi_keluar_mengurangi_stok()
    {
        $response = $this->actingAs($this->user)->post(route('transaksi.store'), [
            'barang_id' => $this->barang->id,
            'jumlah' => 3,
            'tanggal_transaksi' => now()->format('Y-m-d'),
            'tipe' => 'keluar',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $this->assertEquals(7, $this->barang->fresh()->stok);
    }

    public function test_stok_tidak_boleh_minus()
    {
        $response = $this->actingAs($this->user)->post(route('transaksi.store'), [
            'barang_id' => $this->barang->id,
            'jumlah' => 99,
            'tanggal_transaksi' => now()->format('Y-m-d'),
            'tipe' => 'keluar',
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(10, $this->barang->fresh()->stok);
    }
}
