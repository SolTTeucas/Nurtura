<?php

use App\Models\Harvest;
use App\Models\PlantingCycle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function intCycle(User $user, array $override = []): PlantingCycle
{
    $farm = $user->farms()->create([
        'name' => 'Lahan INT',
        'location' => 'Sukamaju',
        'land_area' => 1,
        'land_area_unit' => 'ha',
        'soil_type' => 'Lempung',
        'irrigation_type' => 'Pompa',
    ]);

    return $farm->plantingCycles()->create(array_merge([
        'crop_name' => 'Padi',
        'planting_date' => '2026-05-01',
        'status' => 'active',
    ], $override));
}

function intHarvest(PlantingCycle $cycle, float $qty = 1000): Harvest
{
    return $cycle->harvests()->create([
        'harvest_date' => '2026-09-05',
        'quantity' => $qty,
        'unit' => 'kg',
    ]);
}

function intSale(float $qty): array
{
    return [
        'sale_date' => '2026-09-10',
        'quantity_sold' => $qty,
        'unit_price' => 6000,
        'buyer_name' => 'Tengkulak',
        'payment_status' => 'unpaid',
    ];
}

it('INT-05: dua batch panen dalam satu siklus tersimpan sebagai record terpisah', function () {
    $user = User::factory()->create();
    $cycle = intCycle($user);

    $this->actingAs($user)->postJson('/backend/harvests', [
        'planting_cycle_id' => $cycle->id, 'harvest_date' => '2026-09-05', 'quantity' => 500, 'unit' => 'kg',
    ])->assertCreated();
    $this->actingAs($user)->postJson('/backend/harvests', [
        'planting_cycle_id' => $cycle->id, 'harvest_date' => '2026-09-20', 'quantity' => 300, 'unit' => 'kg',
    ])->assertCreated();

    expect($cycle->harvests()->count())->toBe(2);
    expect($cycle->harvests()->pluck('quantity')->map(fn ($q) => (float) $q)->sort()->values()->all())->toBe([300.0, 500.0]);
});

it('INT-06: jual sebagian lalu sisanya, status ketersediaan berubah', function () {
    $user = User::factory()->create();
    $harvest = intHarvest(intCycle($user));
    $url = "/backend/harvests/{$harvest->id}/sales";

    expect($harvest->fresh()->availability_status)->toBe('Tersedia');

    $this->actingAs($user)->postJson($url, intSale(600))->assertCreated();
    expect($harvest->fresh()->availability_status)->toBe('Terjual Sebagian');
    expect($harvest->fresh()->remaining_quantity)->toBe(400.0);

    $this->actingAs($user)->postJson($url, intSale(400))->assertCreated();
    expect($harvest->fresh()->availability_status)->toBe('Terjual');
    expect($harvest->fresh()->remaining_quantity)->toBe(0.0);
});

it('INT-07: jual melebihi sisa ditolak dan database tidak berubah', function () {
    $user = User::factory()->create();
    $harvest = intHarvest(intCycle($user));
    $url = "/backend/harvests/{$harvest->id}/sales";

    $this->actingAs($user)->postJson($url, intSale(600))->assertCreated();
    $this->actingAs($user)->postJson($url, intSale(401))->assertStatus(422);

    expect($harvest->sales()->count())->toBe(1);
    expect((float) $harvest->sales()->sum('quantity_sold'))->toBe(600.0);
    expect($harvest->fresh()->remaining_quantity)->toBe(400.0);
});

it('INT-08: planting_end_date lebih awal dari planting_date ditolak', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->postJson('/backend/farms', [
        'name' => 'Lahan X',
        'location' => 'Cikembar',
        'land_area' => 1,
        'land_area_unit' => 'ha',
        'soil_type' => 'Aluvial',
        'irrigation_type' => 'Pompa',
        'crop_name' => 'Padi',
        'planting_date' => '2026-05-10',
        'planting_end_date' => '2026-05-01',
    ])->assertStatus(422)->assertJsonValidationErrors('planting_end_date');

    expect($user->farms()->count())->toBe(0);
});

it('INT-09: panen setelah planting_end_date diterima', function () {
    $user = User::factory()->create();
    $cycle = intCycle($user, ['planting_end_date' => '2026-05-10']);

    $this->actingAs($user)->postJson('/backend/harvests', [
        'planting_cycle_id' => $cycle->id, 'harvest_date' => '2026-12-01', 'quantity' => 100, 'unit' => 'kg',
    ])->assertCreated();

    expect($cycle->harvests()->count())->toBe(1);
});

it('INT-10: User B tidak bisa melihat atau mengubah panen dan penjualan User A', function () {
    $a = User::factory()->create();
    $b = User::factory()->create();
    $harvest = intHarvest(intCycle($a));
    $sale = $harvest->sales()->create(intSale(400) + ['gross_amount' => 0]);

    $this->actingAs($b)->putJson("/backend/sales/{$sale->id}", intSale(100))->assertNotFound();
    $this->actingAs($b)->deleteJson("/backend/sales/{$sale->id}")->assertNotFound();
    $this->actingAs($b)->putJson("/backend/harvests/{$harvest->id}", [
        'harvest_date' => '2026-09-05', 'quantity' => 5000, 'unit' => 'kg',
    ])->assertNotFound();

    // daftar milik B kosong, tidak membocorkan data A
    $this->actingAs($b)->getJson('/backend/harvests')->assertOk()->assertJsonPath('total', 0);
    $this->actingAs($b)->getJson('/backend/sales')->assertOk()->assertJsonPath('sales.total', 0);

    // data A tidak berubah
    expect((float) $sale->fresh()->quantity_sold)->toBe(400.0);
    expect((float) $harvest->fresh()->quantity)->toBe(1000.0);
});