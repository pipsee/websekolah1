<?php

namespace Tests\Feature;

use App\Models\FotoOrganisasi;
use App\Models\Organisasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminOrganisasiFotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_a_new_organization(): void
    {
        $admin = new User();
        $admin->role = 'admin';

        $this->actingAs($admin)
            ->post(route('admin.organisasi.store'), [
                'nama' => 'Futsal',
                'slug' => 'futsal',
                'deskripsi' => 'Organisasi dan kegiatan futsal siswa.',
                'ikon' => 'fa-futbol',
            ])
            ->assertRedirect(route('admin.organisasi.index'));

        $this->assertDatabaseHas('organisasi', [
            'slug' => 'futsal',
            'nama' => 'Futsal',
            'deskripsi' => 'Organisasi dan kegiatan futsal siswa.',
            'ikon' => 'fa-futbol',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Futsal')
            ->assertSee(route('organisasi.gallery', 'futsal'));

        $this->get(route('organisasi.gallery', 'futsal'))
            ->assertOk()
            ->assertSee('Futsal')
            ->assertSee('Organisasi dan kegiatan futsal siswa.');
    }

    public function test_admin_can_add_replace_and_remove_organization_photos(): void
    {
        Storage::fake('public');

        $admin = new User();
        $admin->name = 'Organization Admin';
        $admin->role = 'admin';

        $this->actingAs($admin)
            ->post(route('admin.organisasi.foto.store', 'osis'), [
                'fotos' => [UploadedFile::fake()->image('event.jpg')],
            ])
            ->assertRedirect(route('admin.organisasi.index'));

        $this->assertDatabaseCount('foto_organisasi', 1);
        $foto = FotoOrganisasi::where('organisasi', 'osis')->firstOrFail();
        $this->assertDatabaseHas('foto_organisasi', [
            'organisasi' => 'osis',
            'foto' => $foto->foto,
        ]);
        Storage::disk('public')->assertExists($foto->foto);

        $this->get(route('organisasi.gallery', 'osis'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($foto->foto));

        $pathLama = $foto->foto;
        $this->actingAs($admin)
            ->put(route('admin.organisasi.foto.update', ['slug' => 'osis', 'foto' => $foto]), [
                'foto' => UploadedFile::fake()->image('replacement.jpg'),
            ])
            ->assertRedirect(route('admin.organisasi.index'));

        $foto->refresh();
        $this->assertNotSame($pathLama, $foto->foto);
        $this->assertDatabaseHas('foto_organisasi', [
            'id' => $foto->id,
            'foto' => $foto->foto,
        ]);
        Storage::disk('public')->assertMissing($pathLama);
        Storage::disk('public')->assertExists($foto->foto);

        $this->get(route('organisasi.gallery', 'osis'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($foto->foto))
            ->assertDontSee(Storage::disk('public')->url($pathLama));

        $this->actingAs($admin)
            ->delete(route('admin.organisasi.foto.destroy', ['slug' => 'osis', 'foto' => $foto]))
            ->assertRedirect(route('admin.organisasi.index'));

        $this->assertDatabaseMissing('foto_organisasi', ['id' => $foto->id]);
        Storage::disk('public')->assertMissing($foto->foto);
    }

    public function test_unknown_organization_cannot_receive_uploaded_photos(): void
    {
        $admin = new User();
        $admin->role = 'admin';

        $this->actingAs($admin)
            ->post(route('admin.organisasi.foto.store', 'unknown'), [
                'fotos' => [UploadedFile::fake()->image('event.jpg')],
            ])
            ->assertNotFound();
    }

    public function test_admin_can_remove_a_default_photo_from_the_organization_gallery(): void
    {
        $admin = new User();
        $admin->role = 'admin';
        $path = 'frontend/img/organisasi/osis-1.jpeg';

        $this->actingAs($admin)
            ->delete(route('admin.organisasi.foto.default.destroy', [
                'slug' => 'osis',
                'filename' => 'osis-1.jpeg',
            ]))
            ->assertRedirect(route('admin.organisasi.index'));

        $this->assertDatabaseHas('foto_organisasi', [
            'organisasi' => 'osis',
            'foto' => $path,
            'is_hidden' => true,
        ]);
        $this->assertFileExists(public_path($path));

        $this->get(route('organisasi.gallery', 'osis'))
            ->assertOk()
            ->assertDontSee(asset($path));
    }

    public function test_admin_can_update_organization_name_and_description(): void
    {
        $admin = new User();
        $admin->role = 'admin';

        $this->actingAs($admin)
            ->put(route('admin.organisasi.update', 'osis'), [
                'organisasi' => [
                    'osis' => [
                        'nama' => 'OSIS Baru',
                        'deskripsi' => 'Deskripsi organisasi yang telah diperbarui.',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.organisasi.index'));

        $this->assertDatabaseHas('organisasi', [
            'slug' => 'osis',
            'nama' => 'OSIS Baru',
            'deskripsi' => 'Deskripsi organisasi yang telah diperbarui.',
        ]);
        $this->assertSame('OSIS Baru', Organisasi::forPublicPage('osis')['nama']);

        $this->get('/')
            ->assertOk()
            ->assertSee('OSIS Baru')
            ->assertSee('Deskripsi organisasi yang telah diperbarui.');

        $this->get(route('organisasi.gallery', 'osis'))
            ->assertOk()
            ->assertSee('OSIS Baru')
            ->assertSee('Deskripsi organisasi yang telah diperbarui.');
    }
}
