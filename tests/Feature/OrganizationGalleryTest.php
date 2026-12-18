<?php

namespace Tests\Feature;

use App\Models\Galeri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_organization_card_links_to_its_gallery_page(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Belum ada dokumentasi galeri.')
            ->assertSee(route('organisasi.gallery', 'osis'))
            ->assertSee(route('organisasi.gallery', 'pramuka'))
            ->assertSee(route('organisasi.gallery', 'paskibra'))
            ->assertSee(route('organisasi.gallery', 'pmr'))
            ->assertSee(route('organisasi.gallery', 'pikr'));

        foreach ([
            'osis' => ['OSIS', 'osis-1.jpeg'],
            'pramuka' => ['Gudep/Pramuka', 'pramuka-1.jpeg'],
            'paskibra' => ['Paskibra', 'paskibra-1.jpeg'],
            'pmr' => ['PMR', 'pmr-1.jpeg'],
            'pikr' => ['PIK-R', 'pikr-1.jpeg'],
        ] as $slug => [$name, $image]) {
            $this->get(route('organisasi.gallery', $slug))
                ->assertOk()
                ->assertSee($name)
                ->assertSee($image);
        }
    }

    public function test_homepage_displays_a_gallery_from_the_database(): void
    {
        $galeri = Galeri::create([
            'judul' => 'Kegiatan Siswa',
            'slug' => 'kegiatan-siswa',
            'deskripsi' => 'Dokumentasi kegiatan terbaru siswa.',
        ]);
        $galeri->details()->create(['foto' => 'galeri/kegiatan-siswa.jpg']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kegiatan Siswa')
            ->assertSee('Dokumentasi kegiatan terbaru siswa.')
            ->assertSee(asset('storage/galeri/kegiatan-siswa.jpg'))
            ->assertSee(route('galeri.show', 'kegiatan-siswa'))
            ->assertSee('Lihat Semua Galeri');
    }

    public function test_unknown_organization_gallery_returns_not_found(): void
    {
        $this->get(route('organisasi.gallery', 'unknown'))
            ->assertNotFound();
    }
}
