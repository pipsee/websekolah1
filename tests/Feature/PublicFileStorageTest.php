<?php

namespace Tests\Feature;

use App\Support\PublicFileStorage;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicFileStorageTest extends TestCase
{
    public function test_login_form_contains_its_csrf_token(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="_token"', false);
    }

    public function test_supabase_uploads_are_persistent_and_have_public_urls(): void
    {
        config()->set('filesystems.disks.public.driver', 'supabase');
        config()->set('filesystems.supabase_storage', [
            'url' => 'https://school-project.supabase.co',
            'bucket' => 'school-images',
            'service_role_key' => 'test-service-role-key',
            'public_url' => null,
        ]);
        Http::fake();

        $files = app(PublicFileStorage::class);
        $path = $files->store(
            UploadedFile::fake()->create('photo.png', 10, 'image/png'),
            'guru'
        );

        $this->assertStringStartsWith('guru/', $path);
        $this->assertSame(
            'https://school-project.supabase.co/storage/v1/object/public/school-images/'.$path,
            $files->url($path)
        );

        Http::assertSent(function (ClientRequest $request) {
            return $request->method() === 'POST'
                && str_starts_with(
                    $request->url(),
                    'https://school-project.supabase.co/storage/v1/object/school-images/guru/'
                )
                && $request->hasHeader('apikey', 'test-service-role-key')
                && $request->hasHeader('Authorization', 'Bearer test-service-role-key')
                && $request->hasHeader('x-upsert', 'false');
        });

        $files->delete($path);

        Http::assertSent(function (ClientRequest $request) use ($path) {
            return $request->method() === 'DELETE'
                && $request->url() === 'https://school-project.supabase.co/storage/v1/object/school-images'
                && $request->data() === ['prefixes' => [$path]];
        });
    }

    public function test_local_public_files_keep_using_the_public_storage_disk(): void
    {
        config()->set('filesystems.disks.public.driver', 'local');
        Storage::fake('public');

        $files = app(PublicFileStorage::class);
        $path = $files->store(
            UploadedFile::fake()->create('photo.jpg', 10, 'image/jpeg'),
            'guru'
        );

        Storage::disk('public')->assertExists($path);
        $this->assertSame(Storage::disk('public')->url($path), $files->url($path));

        $files->delete($path);

        Storage::disk('public')->assertMissing($path);
    }

    public function test_local_public_urls_do_not_use_a_remote_app_url(): void
    {
        config()->set('filesystems.disks.public.driver', 'local');
        config()->set('filesystems.disks.public.url', null);
        config()->set('app.url', 'https://production.example');

        $this->assertSame(
            '/storage/guru/photo.jpg',
            app(PublicFileStorage::class)->url('guru/photo.jpg')
        );
    }
}
