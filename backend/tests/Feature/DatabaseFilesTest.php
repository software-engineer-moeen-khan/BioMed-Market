<?php

namespace Tests\Feature;

use App\Models\AdImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseFilesTest extends TestCase
{
    use RefreshDatabase;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        $_ENV['FILES_IN_DATABASE'] = $_SERVER['FILES_IN_DATABASE'] = 'true';
        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        unset($_ENV['FILES_IN_DATABASE'], $_SERVER['FILES_IN_DATABASE']);
    }

    public function test_files_round_trip_across_chunks(): void
    {
        $contents = random_bytes(150000);
        $disk = Storage::disk('public');
        $disk->put('ads/photo.bin', $contents);

        $this->assertTrue($disk->exists('ads/photo.bin'));
        $this->assertSame($contents, $disk->get('ads/photo.bin'));
        $this->assertSame(150000, $disk->size('ads/photo.bin'));
        $this->assertDatabaseCount('stored_file_chunks', 3);
        $this->assertFalse(Storage::disk('local')->exists('ads/photo.bin'));
        $this->assertSame(['ads/photo.bin'], $disk->allFiles());
        $this->assertSame(['ads'], $disk->directories());

        $disk->put('ads/photo.bin', 'smaller');
        $this->assertSame('smaller', $disk->get('ads/photo.bin'));
        $this->assertDatabaseCount('stored_file_chunks', 1);

        $disk->delete('ads/photo.bin');
        $this->assertFalse($disk->exists('ads/photo.bin'));
        $this->assertDatabaseCount('stored_file_chunks', 0);
    }

    public function test_uploaded_image_is_served_from_its_storage_url(): void
    {
        $upload = UploadedFile::fake()->createWithContent('logo.png', base64_decode(self::PNG));
        $path = $upload->store('logos', 'public');

        $response = $this->get('/storage/'.$path)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertSame(base64_decode(self::PNG), $response->streamedContent());
        $this->get('/storage/logos/missing.png')->assertNotFound();
    }

    public function test_private_files_are_not_served(): void
    {
        Storage::disk('local')->put('id-cards/card.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');

        $this->get('/storage/id-cards/card.svg')->assertNotFound();
        $this->get('/storage/../private/id-cards/card.svg')->assertNotFound();
    }

    public function test_seeded_ad_images_are_served(): void
    {
        $this->seed();

        $this->get(parse_url(AdImage::first()->url, PHP_URL_PATH))->assertOk();
    }
}
