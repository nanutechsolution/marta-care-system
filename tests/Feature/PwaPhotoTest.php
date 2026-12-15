<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PwaPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $petugas = User::factory()->create();
        $petugas->assignRole('petugas_lapangan');
        Sanctum::actingAs($petugas, ['pwa-sync']);
    }

    public function test_photo_upload_is_idempotent_and_stored_as_document(): void
    {
        Storage::fake('public');
        $clientId = (string) Str::uuid();

        $payload = [
            'client_id' => $clientId,
            'entity_type' => 'beneficiary',
            'caption' => 'Foto Penerima Uji',
            'file' => UploadedFile::fake()->image('penerima.jpg'),
        ];

        $this->post('/api/pwa/photos', $payload)
            ->assertCreated()
            ->assertJsonPath('status', 'synced');

        $this->assertSame(1, Document::count());
        $document = Document::first();
        $this->assertSame('Foto Penerima Uji', $document->title);
        $this->assertSame('internal', $document->classification);
        Storage::disk('public')->assertExists($document->file_path);

        // Kirim ulang file sama (retry) -> dokumen yang sama, tidak dobel.
        $this->post('/api/pwa/photos', array_merge($payload, [
            'file' => UploadedFile::fake()->image('penerima.jpg'),
        ]))->assertOk()->assertJsonPath('document_id', $document->getKey());

        $this->assertSame(1, Document::count());
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');

        $this->post('/api/pwa/photos', [
            'client_id' => (string) Str::uuid(),
            'entity_type' => 'beneficiary',
            'file' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertUnprocessable();
    }
}
