<?php

use App\Models\Partner;

it('membolehkan lebih dari satu mitra pada satu wilayah', function () {
    Partner::factory()->count(2)->create(['regency' => 'Kepulauan Mentawai']);

    expect(Partner::where('regency', 'Kepulauan Mentawai')->count())->toBe(2);
});

it('mitra tanpa izin tertulis belum bisa ditugaskan', function () {
    $partner = Partner::factory()->create(['has_written_permission' => false]);
    $permitted = Partner::factory()->create(['has_written_permission' => true]);

    expect($partner->canBeAssigned())->toBeFalse()
        ->and($permitted->canBeAssigned())->toBeTrue();
});

it('mitra nonaktif tidak bisa ditugaskan meski punya izin', function () {
    $partner = Partner::factory()->create([
        'has_written_permission' => true,
        'is_active' => false,
    ]);

    expect($partner->canBeAssigned())->toBeFalse();
});
