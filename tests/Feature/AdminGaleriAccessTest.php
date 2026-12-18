<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGaleriAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_gallery_requires_authentication(): void
    {
        $this->get(route('admin.galeri.create'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_admin_gallery(): void
    {
        $user = new User();
        $user->role = 'user';

        $this->actingAs($user)
            ->get(route('admin.galeri.create'))
            ->assertForbidden();
    }

    public function test_admin_can_open_gallery_creation_form(): void
    {
        $user = new User();
        $user->name = 'Gallery Admin';
        $user->role = 'admin';

        $this->actingAs($user)
            ->get(route('admin.galeri.create'))
            ->assertOk()
            ->assertSee('Tambah Galeri');
    }

    public function test_admin_gallery_detail_displays_all_photos_and_actions(): void
    {
        $galeri = Galeri::create([
            'judul' => 'Dokumentasi Kegiatan',
            'slug' => 'dokumentasi-kegiatan',
            'deskripsi' => 'Foto kegiatan siswa.',
        ]);
        $galeri->details()->createMany([
            ['foto' => 'galeri/kegiatan-1.jpg'],
            ['foto' => 'galeri/kegiatan-2.jpg'],
        ]);

        $admin = new User();
        $admin->name = 'Gallery Admin';
        $admin->role = 'admin';

        $this->actingAs($admin)
            ->get(route('admin.galeri.show', $galeri))
            ->assertOk()
            ->assertSee('Dokumentasi Kegiatan')
            ->assertSee('Foto kegiatan siswa.')
            ->assertSee(asset('storage/galeri/kegiatan-1.jpg'))
            ->assertSee(asset('storage/galeri/kegiatan-2.jpg'))
            ->assertSee(route('admin.galeri.edit', $galeri))
            ->assertSee(route('galeri.show', $galeri->slug));
    }
}
