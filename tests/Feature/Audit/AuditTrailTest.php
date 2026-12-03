<?php

use App\Models\Activity;
use App\Models\Client;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

beforeEach(function () {
    $this->admin = userWithRole('admin');
    $this->director = userWithRole('director');
    $this->helpdesk = userWithRole('helpdesk');
});

it('mencatat siapa, kapan, nilai sebelum dan sesudah pada perubahan master data', function () {
    $this->actingAs($this->admin);

    $client = Client::factory()->create(['name' => 'Bapenda Mentawai']);
    $client->update(['name' => 'Bapenda Kepulauan Mentawai']);

    $log = Activity::query()
        ->where('subject_type', Client::class)
        ->where('event', 'updated')
        ->latest('id')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->causer_id)->toBe($this->admin->id)
        ->and($log->properties['old']['name'])->toBe('Bapenda Mentawai')
        ->and($log->properties['attributes']['name'])->toBe('Bapenda Kepulauan Mentawai');
});

it('menolak perubahan dan penghapusan audit log', function () {
    $this->actingAs($this->admin);

    Client::factory()->create();
    $log = Activity::query()->latest('id')->firstOrFail();

    $log->update(['description' => 'diubah']);
})->throws(DomainException::class, 'Audit log tidak boleh diubah.');

it('menolak penghapusan audit log', function () {
    $this->actingAs($this->admin);

    Client::factory()->create();
    $log = Activity::query()->latest('id')->firstOrFail();

    $log->delete();
})->throws(DomainException::class, 'Audit log tidak boleh dihapus.');

it('tidak membolehkan tiket dihapus oleh peran mana pun', function () {
    $ticket = Ticket::factory()->create();

    foreach ([$this->admin, $this->helpdesk, $this->director] as $user) {
        Auth::login($user);

        try {
            $ticket->delete();
            $this->fail('Tiket seharusnya tidak bisa dihapus.');
        } catch (DomainException $exception) {
            expect($exception->getMessage())->toContain('Tiket tidak boleh dihapus');
        }
    }

    expect(Ticket::whereKey($ticket->id)->exists())->toBeTrue();
});
