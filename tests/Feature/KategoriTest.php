<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_dapat_melihat_daftar_kategori()
    {
        Kategori::create(['nama_kategori' => 'Elektronik', 'deskripsi' => 'Barang elektronik']);

        $response = $this->actingAs($this->user)->get(route('kategori.index'));

        $response->assertStatus(200);
        $response->assertSee('Elektronik');
    }

    public function test_admin_dapat_membuat_kategori_baru()
    {
        $response = $this->actingAs($this->user)->post(route('kategori.store'), [
            'nama_kategori' => 'Elektronik',
            'deskripsi' => 'Barang elektronik',
        ]);

        $response->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Elektronik']);
    }

    public function test_nama_kategori_harus_unik()
    {
        Kategori::create(['nama_kategori' => 'Elektronik']);

        $response = $this->actingAs($this->user)->post(route('kategori.store'), [
            'nama_kategori' => 'Elektronik',
        ]);

        $response->assertSessionHasErrors('nama_kategori');
    }

    public function test_admin_dapat_mengupdate_kategori()
    {
        $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);

        $response = $this->actingAs($this->user)->put(route('kategori.update', $kategori->id), [
            'nama_kategori' => 'Elektronik Update',
            'deskripsi' => 'Deskripsi baru',
        ]);

        $response->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Elektronik Update']);
    }

    public function test_admin_dapat_menghapus_kategori()
    {
        $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);

        $response = $this->actingAs($this->user)->delete(route('kategori.destroy', $kategori->id));

        $response->assertRedirect(route('kategori.index'));
        $this->assertDatabaseMissing('kategori', ['nama_kategori' => 'Elektronik']);
    }

    public function test_guest_tidak_dapat_mengakses_kategori()
    {
        $response = $this->get(route('kategori.index'));
        $response->assertRedirect(route('login'));
    }
}
