<?php

namespace Tests\Feature;

use Tests\TestCase;

class JurusanPageTest extends TestCase
{
    public function test_each_program_has_its_own_detail_page(): void
    {
        $jurusan = [
            'akuntansi' => 'Akuntansi',
            'mplb' => 'Manajemen Perkantoran dan Layanan Bisnis (MPLB)',
            'pemasaran' => 'Pemasaran (PM)',
            'dpb' => 'Desain Pemodelan Busana (DPB)',
            'rpl' => 'Rekayasa Perangkat Lunak (RPL)',
            'dpib' => 'Desain Pemodelan Informasi Bangunan (DPIB)',
            'kuliner' => 'Kuliner',
            'perhotelan' => 'Perhotelan',
        ];

        foreach ($jurusan as $slug => $nama) {
            $this->get(route('jurusan.show', $slug))
                ->assertOk()
                ->assertSee($nama)
                ->assertSee('Kompetensi yang dipelajari');
        }
    }

    public function test_unknown_program_returns_not_found(): void
    {
        $this->get(route('jurusan.show', 'tidak-ada'))
            ->assertNotFound();
    }
}
