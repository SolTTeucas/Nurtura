<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function acCycle(User $user)
{
    $farm = $user->farms()->create([
        'name' => 'Lahan Tes',
        'location' => 'Sukamaju',
        'land_area' => 1,
        'land_area_unit' => 'ha',
        'soil_type' => 'Lempung',
        'irrigation_type' => 'Pompa',
    ]);

    return $farm->plantingCycles()->create([
        'crop_name' => 'Padi',
        'planting_date' => '2026-05-01',
        'status' => 'active',
    ]);
}

function acPayload(array $override = []): array
{
    return array_merge([
        'phase_key' => 'perawatan',
        'activity_type' => 'Penyiangan',
        'activity_date' => '2026-06-01',
        'title' => 'Menyiangi gulma',
        'quantity' => 2,
        'unit' => 'hari',
    ], $override);
}

it('menyimpan aktivitas untuk siklus milik sendiri', function () {
    $user = User::factory()->create();
    $cycle = acCycle($user);

    $this->actingAs($user)
        ->postJson('/backend/activities', acPayload(['planting_cycle_id' => $cycle->id]))
        ->assertCreated();

    expect($cycle->activities()->count())->toBe(1);
});

it('menolak aktivitas tanpa judul atau tanggal', function () {
    $user = User::factory()->create();
    $cycle = acCycle($user);

    $this->actingAs($user)
        ->postJson('/backend/activities', acPayload(['planting_cycle_id' => $cycle->id, 'title' => '', 'activity_date' => '']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'activity_date']);
});

it('tidak bisa menambah aktivitas ke siklus milik user lain', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $cycle = acCycle($owner);

    $this->actingAs($other)
        ->postJson('/backend/activities', acPayload(['planting_cycle_id' => $cycle->id]))
        ->assertForbidden();

    expect($cycle->activities()->count())->toBe(0);
});

it('list hanya menampilkan aktivitas milik sendiri dan bisa difilter', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $mine = acCycle($owner);
    $theirs = acCycle($other);

    $mine->activities()->create(acPayload());
    $mine->activities()->create(acPayload(['phase_key' => 'panen', 'title' => 'Panen']));
    $theirs->activities()->create(acPayload());

    $this->actingAs($owner)->getJson('/backend/activities')->assertOk()->assertJsonPath('total', 2);
    $this->actingAs($owner)->getJson('/backend/activities?phase_key=panen')->assertOk()->assertJsonPath('total', 1);
});

it('update dan hapus berjalan untuk pemilik, 404 untuk user lain', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $activity = acCycle($owner)->activities()->create(acPayload());

    $this->actingAs($other)->putJson("/backend/activities/{$activity->id}", acPayload())->assertNotFound();
    $this->actingAs($other)->deleteJson("/backend/activities/{$activity->id}")->assertNotFound();

    $this->actingAs($owner)->putJson("/backend/activities/{$activity->id}", acPayload(['title' => 'Judul baru']))->assertOk();
    expect($activity->fresh()->title)->toBe('Judul baru');

    $this->actingAs($owner)->deleteJson("/backend/activities/{$activity->id}")->assertNoContent();
    expect($activity->fresh())->toBeNull();
});

it('tamu ditolak', function () {
    $this->getJson('/backend/activities')->assertUnauthorized();
});