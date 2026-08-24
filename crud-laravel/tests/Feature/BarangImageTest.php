<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BarangImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_store_barang_with_image(): void
    {
        Storage::fake('public');

        $response = $this->postJson('/api/barang', [
            'kode_barang' => 'BRG-IMG-001',
            'nama_barang' => 'Kaos Polos',
            'harga' => 120000,
            'stok' => 10,
            'gambar' => UploadedFile::fake()->image('kaos.jpg'),
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('kode_barang', 'BRG-IMG-001');

        $this->assertNotNull($response->json('gambar'));
        Storage::disk('public')->assertExists($response->json('gambar'));
    }
}
