<?php

use App\Models\PlantingCycle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function pcCycle(User $user, array $override = []): PlantingCycle
{
    $farm = $user->farms()->create([
        'name' => 'Lahan Siklus',
        'location' => 'Sukamaju',
        'land_area' => 1,
        'land_area_unit' => 'ha',
        'soil_type' => 'Lempung',
        'irrigation_type' => 'Pompa',
    ]);

    return $farm->plantingCycles()->create(array_merge([
        'crop_name' => 'Padi',
        'planting_date' => '2026-05-01',
        'status' => 'completed',
    ], $override));
}

function pcPayload(array $override = []): array
{
    return array_merge([
        'crop_name' => 'Cabai',
        'crop_variety' => 'Rawit',
        'planting_date' => '2026-11-01',
    ], $override);
}

it('INT-02: siklus kedua pada lahan yang sama tidak menimpa siklus pertama', function () {
    $user = User::factory()->create();
    $first = pcCycle($user);

    $this->actingAs($user)
        ->postJson("/backend/farms/{$first->farm_id}/cycles", pcPayload())
        ->assertCreated();

    expect($first->farm->plantingCycles()->count())->toBe(2);
    expect($first->fresh()->crop_name)->toBe('Padi');
    expect($first->fresh()->status)->toBe('completed');
});

it('status default: tanggal lampau active, tanggal depan planned', function () {
    $user = User::factory()->create();
    $farmId = pcCycle($user)->farm_id;

    $this->actingAs($user)->postJson("/backend/farms/{$farmId}/cycles", pcPayload(['planting_date' => '2020-01-01']))->assertCreated();
    $this->actingAs($user)->postJson("/backend/farms/{$farmId}/cycles", pcPayload(['planting_date' => '2099-01-01']))->assertCreated();

    $statuses = PlantingCycle::where('farm_id', $farmId)->where('crop_name', 'Cabai')->orderBy('planting_date')->pluck('status')->all();
    expect($statuses)->toBe(['active', 'planned']);
});

it('menolak planting_end_date lebih awal dan status tidak dikenal', function () {
    $user = User::factory()->create();
    $farmId = pcCycle($user)->farm_id;

    $this->actingAs($user)
        ->postJson("/backend/farms/{$farmId}/cycles", pcPayload(['planting_end_date' => '2026-10-01']))
        ->assertStatus(422)->assertJsonValidationErrors('planting_end_date');

    $this->actingAs($user)
        ->postJson("/backend/farms/{$farmId}/cycles", pcPayload(['status' => 'selesai']))
        ->assertStatus(422)->assertJsonValidationErrors('status');
});

it('user lain tidak bisa menambah, melihat, mengubah, atau menghapus siklus', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $cycle = pcCycle($owner);

    $this->actingAs($other)->postJson("/backend/farms/{$cycle->farm_id}/cycles", pcPayload())->assertNotFound();
    $this->actingAs($other)->getJson("/backend/planting-cycles/{$cycle->id}")->assertNotFound();
    $this->actingAs($other)->putJson("/backend/planting-cycles/{$cycle->id}", pcPayload(['status' => 'active']))->assertNotFound();
    $this->actingAs($other)->deleteJson("/backend/planting-cycles/{$cycle->id}")->assertNotFound();

    expect($cycle->farm->plantingCycles()->count())->toBe(1);
});

it('update mengubah status dan tanggal aktual selesai', function () {
    $user = User::factory()->create();
    $cycle = pcCycle($user, ['status' => 'active']);

    $this->actingAs($user)->putJson("/backend/planting-cycles/{$cycle->id}", pcPayload([
        'status' => 'completed',
        'actual_end_date' => '2026-12-05',
    ]))->assertOk();

    expect($cycle->fresh()->status)->toBe('completed');

    $this->actingAs($user)->putJson("/backend/planting-cycles/{$cycle->id}", pcPayload([
        'status' => 'completed',
        'actual_end_date' => '2026-10-01',
    ]))->assertStatus(422)->assertJsonValidationErrors('actual_end_date');
});

it('show memuat ringkasan biaya, panen, dan aktivitas', function () {
    $user = User::factory()->create();
    $cycle = pcCycle($user);
    $cycle->expenses()->create([
        'category' => 'Pupuk', 'expense_date' => '2026-06-01', 'description' => 'Urea',
        'quantity' => 100, 'unit' => 'kg', 'unit_price' => 2500,
    ]);
    $cycle->harvests()->create(['harvest_date' => '2026-09-05', 'quantity' => 500, 'unit' => 'kg']);

    $response = $this->actingAs($user)->getJson("/backend/planting-cycles/{$cycle->id}")
        ->assertOk()
        ->assertJsonCount(1, 'harvests');

    expect((float) $response->json('expenses_sum_amount'))->toBe(250000.0);
});

it('INT-11: siklus yang punya transaksi tidak bisa dihapus dan datanya tetap', function () {
    $user = User::factory()->create();
    $cycle = pcCycle($user);
    $cycle->expenses()->create([
        'category' => 'Benih', 'expense_date' => '2026-05-02', 'description' => 'Benih',
        'quantity' => 10, 'unit' => 'kg', 'unit_price' => 15000,
    ]);

    $this->actingAs($user)->deleteJson("/backend/planting-cycles/{$cycle->id}")->assertStatus(422);

    expect(PlantingCycle::find($cycle->id))->not->toBeNull();
    expect($cycle->expenses()->count())->toBe(1);
});

it('siklus kosong bisa dihapus beserta rencana input dan jadwal panen', function () {
    $user = User::factory()->create();
    $cycle = pcCycle($user, ['status' => 'planned']);
    $cycle->inputs()->create(['input_type' => 'fertilizer', 'name' => 'Urea', 'quantity' => 10, 'unit' => 'kg']);
    $cycle->harvestSchedules()->create(['start_date' => '2026-09-01']);

    $this->actingAs($user)->deleteJson("/backend/planting-cycles/{$cycle->id}")->assertNoContent();

    expect(PlantingCycle::find($cycle->id))->toBeNull();
});

it('tamu ditolak', function () {
    $this->postJson('/backend/farms/1/cycles', pcPayload())->assertUnauthorized();
});