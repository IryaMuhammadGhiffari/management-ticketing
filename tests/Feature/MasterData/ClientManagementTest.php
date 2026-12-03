<?php

use App\Models\Client;
use App\Models\Location;
use App\Models\Unit;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Gate;

beforeEach(function () {
    $this->admin = userWithRole('admin');
    $this->helpdesk = userWithRole('helpdesk');
    $this->director = userWithRole('director');
});

it('hanya admin yang boleh membuat dan mengubah klien', function () {
    expect(Gate::forUser($this->admin)->allows('create', Client::class))->toBeTrue()
        ->and(Gate::forUser($this->helpdesk)->allows('create', Client::class))->toBeFalse()
        ->and(Gate::forUser($this->director)->allows('create', Client::class))->toBeFalse();
});

it('semua peran boleh membaca data klien', function () {
    $client = Client::factory()->create();

    foreach ([$this->admin, $this->helpdesk, $this->director] as $user) {
        expect(Gate::forUser($user)->allows('view', $client))->toBeTrue();
    }
});

it('menolak nama klien duplikat', function () {
    Client::factory()->create(['name' => 'Bapenda Mentawai']);

    Client::factory()->create(['name' => 'Bapenda Mentawai']);
})->throws(QueryException::class);

it('tidak bisa menghapus klien yang sudah punya unit', function () {
    $unit = Unit::factory()->create();

    $unit->location->client->delete();
})->throws(DomainException::class);

it('boleh menghapus klien yang belum punya unit atau kontrak', function () {
    $client = Client::factory()->create();

    expect($client->delete())->toBeTrue();
});

it('menandai lokasi tanpa koordinat sebagai belum terpetakan', function () {
    $unmapped = Location::factory()->unmapped()->create();
    $mapped = Location::factory()->create();

    expect($unmapped->isMapped())->toBeFalse()
        ->and($mapped->isMapped())->toBeTrue()
        ->and(Location::mapped()->pluck('id')->all())->toBe([$mapped->id]);
});

it('menolak penghapusan lokasi yang sudah punya unit', function () {
    $unit = Unit::factory()->create();

    $unit->location->delete();
})->throws(DomainException::class);
