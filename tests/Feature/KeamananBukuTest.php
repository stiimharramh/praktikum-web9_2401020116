<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeamananBukuTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembaca_tidak_bisa_membuka_form_tambah_buku(): void
    {
        $pembaca = User::factory()->create([
            'role' => 'pembaca',
        ]);

        $response = $this->actingAs($pembaca)->get('/buku/create');

        $response->assertForbidden();
    }

    public function test_pembaca_tidak_bisa_menambahkan_buku(): void
    {
        $pembaca = User::factory()->create([
            'role' => 'pembaca',
        ]);

        $response = $this->actingAs($pembaca)->post('/buku', [
            'kode' => 'BK005',
            'judul' => 'Pengujian Keamanan',
            'kategori_id' => 1,
        ]);

        $response->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $response = $this->get('/buku');

        $response->assertRedirect('/login');
    }
}
