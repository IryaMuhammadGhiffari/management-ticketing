<?php

use App\Models\User;

it('menampilkan halaman login panel admin', function () {
    $this->get('/admin/login')->assertOk();
});

it('mengizinkan pengguna dengan peran login membuka panel', function (string $role) {
    $this->actingAs(userWithRole($role))
        ->get('/admin')
        ->assertOk();
})->with(['admin', 'helpdesk', 'director']);

it('menolak pengguna tanpa peran membuka panel', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/admin')
        ->assertForbidden();
});
