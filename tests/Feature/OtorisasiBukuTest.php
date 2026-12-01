<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtorisasiBukuTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembaca_tidak_bisa_menambahkan_buku(): void
    {
        // Membuat akun pembaca
        $pembaca = User::factory()->create();

        $pembaca->forceFill([
            'role' => 'pembaca'
        ])->save();

        // Login sebagai pembaca
        $this->actingAs($pembaca);

        // Menghitung jumlah buku sebelum pengujian
        $jumlahSebelum = Buku::count();

        // Mencoba mengirim data buku
        $response = $this->post('/buku', [
            'kode' => 'UJI12',
            'judul' => 'Uji Pembaca',
            'kategori_id' => 1,
        ]);

        // Memastikan akses ditolak
        $response->assertForbidden();

        // Memastikan jumlah buku tidak berubah
        $this->assertSame($jumlahSebelum, Buku::count());
    }
}
