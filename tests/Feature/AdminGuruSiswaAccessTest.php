<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminGuruSiswaAccessTest extends TestCase
{
    public function test_guru_and_siswa_routes_require_authentication(): void
    {
        $this->get(route('admin.guru.index'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.siswa.index'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_guru_or_siswa_routes(): void
    {
        $user = new User();
        $user->role = 'user';

        $this->actingAs($user)
            ->get(route('admin.guru.index'))
            ->assertForbidden();

        $this->get(route('admin.siswa.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_guru_creation_form(): void
    {
        $user = new User();
        $user->name = 'Data Admin';
        $user->role = 'admin';

        $this->actingAs($user)
            ->get(route('admin.guru.create'))
            ->assertOk()
            ->assertSee('Tambah Guru');
    }
}
