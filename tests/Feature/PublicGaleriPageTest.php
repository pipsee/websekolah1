<?php

namespace Tests\Feature;

use App\Models\Galeri;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class PublicGaleriPageTest extends TestCase
{
    public function test_guest_can_render_public_gallery_pages(): void
    {
        $galeris = new LengthAwarePaginator([], 0, 12);
        $index = view('frontend.galeri.index', compact('galeris'))->render();

        $galeri = new Galeri(['judul' => 'Dokumentasi Sekolah', 'slug' => 'dokumentasi-sekolah']);
        $galeri->setRelation('details', collect());
        $show = view('frontend.galeri.show', compact('galeri'))->render();

        $this->assertStringContainsString('Belum ada foto galeri.', $index);
        $this->assertStringContainsString('Dokumentasi Sekolah', $show);
        $this->assertStringNotContainsString('Panel Administrator', $index);
    }
}
